<?php

namespace App\Services;

use App\Models\Dictionary;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class DictionaryService
{
    private ?bool $redisReady = null;

    private function resolveDriver(?string $requested): string
    {
        $driver = strtolower(trim((string) ($requested ?: env('DICTIONARY_DRIVER', 'redis'))));

        return in_array($driver, ['redis', 'sqlite'], true) ? $driver : 'redis';
    }

    private function isRedisReady(): bool
    {
        if ($this->redisReady !== null) {
            return $this->redisReady;
        }

        try {
            return $this->redisReady = ((int) Redis::hLen('dictionary:by_id') > 0);
        } catch (\Throwable $e) {
            Log::warning('Redis unavailable, falling back to SQLite: ' . $e->getMessage());
            return $this->redisReady = false;
        }
    }

    public function count(?string $driver = null): array
    {
        if ($this->resolveDriver($driver) === 'redis') {
            try {
                if ($this->isRedisReady()) {
                    return [
                        'count' => (int) Redis::hLen('dictionary:by_id'),
                        'driver' => 'redis',
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Redis count failed, falling back to SQLite: ' . $e->getMessage());
            }
        }

        return [
            'count' => Dictionary::count(),
            'driver' => 'sqlite',
        ];
    }

    public function findByWord(string $word, ?string $driver = null): array
    {
        if ($this->resolveDriver($driver) === 'redis') {
            try {
                if ($this->isRedisReady()) {
                    $id = Redis::hGet('dictionary:by_word', mb_strtolower(trim($word), 'UTF-8'));

                    if (! $id) {
                        return ['entry' => null, 'driver' => 'redis'];
                    }

                    $raw = Redis::hGet('dictionary:by_id', (string) $id);

                    return [
                        'entry' => $raw ? json_decode($raw) : null,
                        'driver' => 'redis',
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Redis findByWord failed, falling back to SQLite: ' . $e->getMessage());
            }
        }

        return [
            'entry' => Dictionary::select('id', 'word', 'meaning')
                ->where('word', $word)
                ->first(),
            'driver' => 'sqlite',
        ];
    }

    public function browse(?string $letter, int $page = 1, int $perPage = 10, ?string $driver = null): array
    {
        $page = max(1, $page);

        if ($this->resolveDriver($driver) === 'redis') {
            try {
                if ($this->isRedisReady()) {
                    $offset = ($page - 1) * $perPage;

                    if ($letter && preg_match('/^[A-Za-z]$/', $letter)) {
                        $prefix = mb_strtolower($letter, 'UTF-8');
                        $min = "[{$prefix}";
                        $max = "[{$prefix}\xff";

                        $total = (int) Redis::zLexCount('dictionary:lex', $min, $max);
                        $members = $total > 0
                            ? Redis::zRangeByLex('dictionary:lex', $min, $max, $offset, $perPage)
                            : [];
                    } else {
                        $total = (int) Redis::zCard('dictionary:lex');
                        $members = $total > 0
                            ? Redis::zRange('dictionary:lex', $offset, $offset + $perPage - 1)
                            : [];
                    }

                    $paginator = new LengthAwarePaginator(
                        $this->fetchByMembers($members),
                        $total,
                        $perPage,
                        $page,
                        [
                            'path' => request()->url(),
                            'query' => request()->query(),
                        ]
                    );

                    return ['words' => $paginator, 'driver' => 'redis'];
                }
            } catch (\Throwable $e) {
                Log::warning('Redis browse failed, falling back to SQLite: ' . $e->getMessage());
            }
        }

        $builder = Dictionary::select('id', 'word', 'meaning');

        if ($letter && preg_match('/^[A-Za-z]$/', $letter)) {
            $builder->where('word', 'LIKE', "{$letter}%");
        }

        return [
            'words' => $builder->orderBy('word', 'ASC')->paginate($perPage, ['*'], 'page', $page),
            'driver' => 'sqlite',
        ];
    }

    public function search(string $query, bool $paginate = false, int $page = 1, int $perPage = 10, ?string $driver = null): array
    {
        $page = max(1, $page);

        if ($this->resolveDriver($driver) === 'redis') {
            try {
                if ($this->isRedisReady()) {
                    $lower = mb_strtolower(trim($query), 'UTF-8');

                    // Fast path for autocomplete dropdown (avoids scanning 102k words on every keystroke)
                    if (! $paginate) {
                        $prefixMembers = Redis::zRangeByLex('dictionary:lex', "[{$lower}", "[{$lower}\xff", 0, 300);
                        $rank1 = [];
                        $rank2 = [];
                        $rank3 = [];

                        foreach ($prefixMembers as $member) {
                            $pos = strrpos($member, "\t");
                            if ($pos === false) {
                                continue;
                            }

                            $word = substr($member, 0, $pos);
                            $id = substr($member, $pos + 1);

                            if ($word === $lower) {
                                $rank1[] = $id;
                            } elseif (! str_contains($word, ' ')) {
                                $rank2[] = $id;
                            } else {
                                $rank3[] = $id;
                            }
                        }

                        $topIds = array_slice(array_merge($rank1, $rank2, $rank3), 0, 5);

                        if (count($topIds) === 5) {
                            return [
                                'result' => $this->fetchByIds($topIds),
                                'driver' => 'redis',
                            ];
                        }
                    }

                    $cacheKey = 'dictionary:search:' . md5($lower);
                    $cached = Redis::get($cacheKey);

                    if ($cached !== false && $cached !== null) {
                        $rankedIds = json_decode($cached, true);
                    } else {
                        $blob = Redis::get('dictionary:lex_blob');

                        if (! is_string($blob) || $blob === '') {
                            throw new \RuntimeException('Missing dictionary:lex_blob in Redis.');
                        }

                        $pattern = '/^([^\t\n]*' . preg_quote($lower, '/') . '[^\t\n]*)\t(\d+)$/m';
                        preg_match_all($pattern, $blob, $matches, PREG_SET_ORDER);

                        $rank1 = [];
                        $rank2 = [];
                        $rank3 = [];
                        $rank4 = [];

                        foreach ($matches as $match) {
                            $word = $match[1];
                            $id = $match[2];

                            if ($word === $lower) {
                                $rank1[] = $id;
                            } elseif (str_starts_with($word, $lower)) {
                                if (! str_contains($word, ' ')) {
                                    $rank2[] = $id;
                                } else {
                                    $rank3[] = $id;
                                }
                            } else {
                                $rank4[] = $id;
                            }
                        }

                        $rankedIds = array_merge($rank1, $rank2, $rank3, $rank4);
                        Redis::setex($cacheKey, 86400, json_encode($rankedIds));
                    }

                    if (! $paginate) {
                        return [
                            'result' => $this->fetchByIds(array_slice($rankedIds, 0, 5)),
                            'driver' => 'redis',
                        ];
                    }

                    $offset = ($page - 1) * $perPage;
                    $pageIds = array_slice($rankedIds, $offset, $perPage);

                    $paginator = new LengthAwarePaginator(
                        $this->fetchByIds($pageIds),
                        count($rankedIds),
                        $perPage,
                        $page,
                        [
                            'path' => request()->url(),
                            'query' => request()->query(),
                        ]
                    );

                    return ['result' => $paginator, 'driver' => 'redis'];
                }
            } catch (\Throwable $e) {
                Log::warning('Redis search failed, falling back to SQLite: ' . $e->getMessage());
            }
        }

        $builder = Dictionary::select('id', 'word', 'meaning')
            ->where('word', 'LIKE', "%{$query}%")
            ->orderByRaw("
                CASE
                    WHEN word = ? THEN 1
                    WHEN word LIKE ? AND word NOT LIKE '% %' THEN 2
                    WHEN word LIKE ? THEN 3
                    ELSE 4
                END
            ", [$query, "{$query}%", "{$query}%"])
            ->orderBy('word', 'ASC');

        if ($paginate) {
            return [
                'result' => $builder->paginate($perPage, ['*'], 'page', $page),
                'driver' => 'sqlite',
            ];
        }

        return [
            'result' => $builder->limit(5)->get()->all(),
            'driver' => 'sqlite',
        ];
    }

    private function fetchByMembers(array $members): array
    {
        $ids = [];

        foreach ($members as $member) {
            $pos = strrpos($member, "\t");
            if ($pos !== false) {
                $ids[] = substr($member, $pos + 1);
            }
        }

        return $this->fetchByIds($ids);
    }

    private function fetchByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $rawList = Redis::hMGet('dictionary:by_id', $ids);
        $items = [];

        foreach ($rawList as $raw) {
            if (! empty($raw)) {
                $items[] = json_decode($raw);
            }
        }

        return $items;
    }
}