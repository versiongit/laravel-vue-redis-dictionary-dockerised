<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class LoadDictionaryToRedis extends Command
{
    protected $signature = 'dictionary:load-redis {--force : Reload even if Redis already has entries}';

    protected $description = 'Load all dictionary entries from SQLite into Redis';

    public function handle(): int
    {
        if (! $this->option('force') && Redis::hlen('dictionary:by_id') > 0) {
            $count = Redis::hlen('dictionary:by_id');
            $this->info("Dictionary already loaded in Redis ({$count} entries). Skipping.");
            return self::SUCCESS;
        }

        if ($this->option('force')) {
            Redis::del('dictionary:by_id', 'dictionary:lex', 'dictionary:by_word');
        }

        $this->info('Loading dictionary from SQLite into Redis...');
        $start = microtime(true);

        $chunk = [];
        $count = 0;

        foreach (DB::table('dictionary')->select('id', 'word', 'meaning')->cursor() as $row) {
            $chunk[] = $row;
            $count++;

            if (count($chunk) >= 2000) {
                $this->flushChunk($chunk);
                $chunk = [];
            }
        }

        if (! empty($chunk)) {
            $this->flushChunk($chunk);
        }

        $seconds = round(microtime(true) - $start, 2);
        $this->info("Loaded {$count} entries into Redis in {$seconds}s.");

        return self::SUCCESS;
    }

    private function flushChunk(array $chunk): void
    {
        Redis::pipeline(function ($pipe) use ($chunk) {
            foreach ($chunk as $row) {
                $id = (string) $row->id;
                $word = trim((string) $row->word);
                $lower = mb_strtolower($word, 'UTF-8');

                $pipe->hSet('dictionary:by_id', $id, json_encode([
                    'id' => (int) $row->id,
                    'word' => $word,
                    'meaning' => $row->meaning,
                ], JSON_UNESCAPED_UNICODE));

                $pipe->zAdd('dictionary:lex', 0, $lower . '|' . $id);
                $pipe->hSetNx('dictionary:by_word', $lower, $id);
            }
        });
    }
}