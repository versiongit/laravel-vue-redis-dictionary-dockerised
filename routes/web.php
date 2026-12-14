<?php

use App\Models\Dictionary;
use App\Models\SearchLog;
use App\Models\WordOfTheDay;
use App\Services\WordOfTheDayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Services\DictionaryService;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function (WordOfTheDayService $wotdService) {
    $wotdRecord = $wotdService->getOrGenerateForToday();

    $wordOfTheDay = $wotdRecord ? [
        'word' => $wotdRecord->dictionary->word,
        'meaning' => $wotdRecord->dictionary->meaning,
        'date' => $wotdRecord->date,
    ] : null;

    return Inertia::render('Dashboard', [
        'wordOfTheDay' => $wordOfTheDay,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('word-of-the-day/history', function () {
    $currentYear = now()->year;

    $history = WordOfTheDay::with('dictionary')
        ->whereYear('date', $currentYear)
        ->where('date', '<=', now()->toDateString())
        ->orderBy('date', 'desc')
        ->get()
        ->map(fn ($item) => [
            'id' => $item->id,
            'date' => $item->date,
            'word' => $item->dictionary->word,
            'meaning' => $item->dictionary->meaning,
        ]);

    return Inertia::render('WordOfTheDayHistory', [
        'history' => $history,
        'year' => $currentYear,
    ]);
})->middleware(['auth', 'verified'])->name('wotd.history');

// Route::get('words', function (Request $request) {
//     $startTime = microtime(true);
//     $letter = $request->input('letter');

//     $query = Dictionary::select('id', 'word', 'meaning');

//     if ($letter && preg_match('/^[A-Za-z]$/', $letter)) {
//         $query->where('word', 'LIKE', "{$letter}%");
//     }

//     $words = $query->orderBy('word', 'ASC')->paginate(10);
//     $executionTime = round((microtime(true) - $startTime) * 1000, 2);

//     $favouriteIds = Auth::user() ? Auth::user()->favourites()->pluck('dictionary_id')->toArray() : [];

//     return response()->json([
//         'words' => $words,
//         'execution_time' => $executionTime,
//         'favourite_ids' => $favouriteIds,
//     ]);
// })->middleware(['auth', 'verified'])->name('words');

// Route::get('search', function (Request $request) {
//     $startTime = microtime(true);
//     $query = $request->input('q');
//     $paginate = $request->input('paginate');

//     // Return empty list if query is empty or too short
//     if (! $query || strlen($query) < 1) {
//         return response()->json([
//             'results' => [],
//             'words' => [
//                 'data' => [],
//                 'current_page' => 1,
//                 'last_page' => 1,
//                 'total' => 0,
//             ],
//             'execution_time' => 0,
//             'favourite_ids' => [],
//         ]);
//     }

//     $builder = Dictionary::select('id', 'word', 'meaning')
//         ->where('word', 'LIKE', "%{$query}%")
//         ->orderByRaw("
//             CASE
//                 WHEN word = ? THEN 1
//                 WHEN word LIKE ? AND word NOT LIKE '% %' THEN 2
//                 WHEN word LIKE ? THEN 3
//                 ELSE 4
//             END
//         ", [$query, "{$query}%", "{$query}%"])
//         ->orderBy('word', 'ASC');

//     $favouriteIds = Auth::user() ? Auth::user()->favourites()->pluck('dictionary_id')->toArray() : [];

//     if ($paginate) {
//         $words = $builder->paginate(10);
//         $executionTime = round((microtime(true) - $startTime) * 1000, 2);

//         SearchLog::create([
//             'user_id' => Auth::id(),
//             'query' => "{$query}",
//             'execution_time' => $executionTime,
//             'status' => '200 OK',
//         ]);

//         return response()->json([
//             'words' => $words,
//             'execution_time' => $executionTime,
//             'favourite_ids' => $favouriteIds,
//         ]);
//     }

//     // Search database for words starting with $query
//     $suggestions = $builder->limit(5)->get();
//     $executionTime = round((microtime(true) - $startTime) * 1000, 2);

//     return response()->json([
//         'results' => $suggestions,
//         'execution_time' => $executionTime,
//         'favourite_ids' => $favouriteIds,
//     ]);
// })->middleware(['auth', 'verified'])->name('search');

// Route::get('/api/search', function (Request $request) {
//     $startTime = microtime(true);
//     $query = $request->input('q');

//     if (! $query || strlen($query) < 1) {
//         return response()->json([
//             'status' => 'error',
//             'message' => 'Query parameter q is required.',
//             'results' => [],
//             'execution_time' => 0,
//         ], 400);
//     }

//     $words = Dictionary::select('id', 'word', 'meaning')
//         ->where('word', 'LIKE', "%{$query}%")
//         ->orderByRaw("
//             CASE
//                 WHEN word = ? THEN 1
//                 WHEN word LIKE ? AND word NOT LIKE '% %' THEN 2
//                 WHEN word LIKE ? THEN 3
//                 ELSE 4
//             END
//         ", [$query, "{$query}%", "{$query}%"])
//         ->orderBy('word', 'ASC')
//         ->paginate(10);

//     $executionTime = round((microtime(true) - $startTime) * 1000, 2);

//     return response()->json([
//         'status' => 'success',
//         'query' => $query,
//         'data' => $words,
//         'execution_time_ms' => $executionTime,
//     ]);
// })->name('api.search');

Route::get('words', function (Request $request, DictionaryService $dictionary) {
    $startTime = microtime(true);
    $letter = $request->input('letter');
    $driver = $request->input('driver');

    $res = $dictionary->browse($letter, (int) $request->input('page', 1), 10, $driver);
    $executionTime = round((microtime(true) - $startTime) * 1000, 2);

    $favouriteIds = Auth::user() ? Auth::user()->favourites()->pluck('dictionary_id')->toArray() : [];

    return response()->json([
        'words' => $res['words'],
        'execution_time' => $executionTime,
        'driver' => $res['driver'],
        'favourite_ids' => $favouriteIds,
    ]);
})->middleware(['auth', 'verified'])->name('words');

Route::get('search', function (Request $request, DictionaryService $dictionary) {
    $startTime = microtime(true);
    $query = $request->input('q');
    $paginate = (bool) $request->input('paginate');
    $driver = $request->input('driver');

    if (! $query || strlen($query) < 1) {
        return response()->json([
            'results' => [],
            'words' => [
                'data' => [],
                'current_page' => 1,
                'last_page' => 1,
                'total' => 0,
            ],
            'execution_time' => 0,
            'driver' => $driver ?: 'redis',
            'favourite_ids' => [],
        ]);
    }

    $favouriteIds = Auth::user() ? Auth::user()->favourites()->pluck('dictionary_id')->toArray() : [];

    if ($paginate) {
        $res = $dictionary->search($query, true, (int) $request->input('page', 1), 10, $driver);
        $executionTime = round((microtime(true) - $startTime) * 1000, 2);

        SearchLog::create([
            'user_id' => Auth::id(),
            'query' => "{$query}",
            'execution_time' => $executionTime,
            'status' => '200 OK',
        ]);

        return response()->json([
            'words' => $res['result'],
            'execution_time' => $executionTime,
            'driver' => $res['driver'],
            'favourite_ids' => $favouriteIds,
        ]);
    }

    $res = $dictionary->search($query, false, 1, 5, $driver);
    $executionTime = round((microtime(true) - $startTime) * 1000, 2);

    return response()->json([
        'results' => $res['result'],
        'execution_time' => $executionTime,
        'driver' => $res['driver'],
        'favourite_ids' => $favouriteIds,
    ]);
})->middleware(['auth', 'verified'])->name('search');

Route::get('/api/search', function (Request $request, DictionaryService $dictionary) {
    $startTime = microtime(true);
    $query = $request->input('q');
    $driver = $request->input('driver');

    if (! $query || strlen($query) < 1) {
        return response()->json([
            'status' => 'error',
            'message' => 'Query parameter q is required.',
            'results' => [],
            'execution_time' => 0,
        ], 400);
    }

    $res = $dictionary->search($query, true, (int) $request->input('page', 1), 10, $driver);
    $executionTime = round((microtime(true) - $startTime) * 1000, 2);

    return response()->json([
        'status' => 'success',
        'driver' => $res['driver'],
        'query' => $query,
        'data' => $res['result'],
        'execution_time_ms' => $executionTime,
    ]);
})->name('api.search');

Route::get('stats', function (Request $request, DictionaryService $dictionary) {
    // $TotalWords = Dictionary::count();
    $TotalWords = $dictionary->count()['count'];
    $totalRequests = SearchLog::count();
    $avgSpeed = round(SearchLog::avg('execution_time') ?? 0, 2);
    $recentLogs = SearchLog::latest()->take(10)->get()->map(function ($log) {
        return [
            'query' => $log->query,
            'speed' => $log->execution_time.' ms',
            'status' => $log->status,
            'time' => $log->created_at->format('h:i:s A'),
        ];
    });

    return Inertia::render('Stats', [
        'TotalWords' => $TotalWords,
        'totalRequests' => $totalRequests,
        'avgSpeed' => $avgSpeed,
        'queryLogs' => $recentLogs,
    ]);
})->middleware(['auth', 'verified'])->name('stats');

Route::get('history', function () {
    $history = SearchLog::where('user_id', Auth::id())
        ->latest()
        ->paginate(15)
        ->through(fn ($log) => [
            'id' => $log->id,
            'query' => $log->query,
            'execution_time' => $log->execution_time,
            'created_at' => $log->created_at->diffForHumans(),
        ]);

    return Inertia::render('History', [
        'history' => $history,
    ]);
})->middleware(['auth', 'verified'])->name('history');

Route::get('favourite', function () {
    $favourites = Auth::user()->favourites()->paginate(12);

    return Inertia::render('Favourite', [
        'favourites' => $favourites,
    ]);
})->middleware(['auth', 'verified'])->name('favourite');

Route::post('favourite/toggle', function (Request $request) {
    $request->validate([
        'dictionary_id' => 'required|exists:dictionary,id',
    ]);

    $user = Auth::user();
    $dictionaryId = $request->input('dictionary_id');

    $attached = $user->favourites()->toggle($dictionaryId);
    $isFavourite = count($attached['attached']) > 0;

    return response()->json([
        'status' => 'success',
        'is_favourite' => $isFavourite,
    ]);
})->middleware(['auth', 'verified'])->name('favourite.toggle');

// Route::get('/api', function () {
//     $data = Dictionary::select()->where('word', 'verbose')->limit(1)->get();

//     return view('apiPage', ['data' => $data]);
// })->name('api');

Route::get('/api', function (Request $request, DictionaryService $dictionary) {
    $res = $dictionary->findByWord('verbose', $request->input('driver'));
    $data = $res['entry'] ? collect([$res['entry']]) : collect();

    return view('apiPage', ['data' => $data]);
})->name('api');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';