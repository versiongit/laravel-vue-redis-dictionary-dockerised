<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Dictionary;
use App\Models\WordOfTheDay;
use App\Services\WordOfTheDayService;
use Illuminate\Http\Request;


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
        'wordOfTheDay' => $wordOfTheDay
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
        'year' => $currentYear
    ]);
})->middleware(['auth', 'verified'])->name('wotd.history');

Route::get('words', function (Request $request) {
    $startTime = microtime(true);
    $letter = $request->input('letter');

    $query = Dictionary::select('id', 'word', 'meaning');

    if ($letter && preg_match('/^[A-Za-z]$/', $letter)) {
        $query->where('word', 'LIKE', "{$letter}%");
    }

    $words = $query->orderBy('word', 'ASC')->paginate(10);
    $executionTime = round((microtime(true) - $startTime) * 1000, 2);

    return response()->json([
        'words' => $words,
        'execution_time' => $executionTime
    ]);
})->middleware(['auth', 'verified'])->name('words');

Route::get('search', function (Request $request) {
    $startTime = microtime(true);
    $query = $request->input('q');
    // $query = "v";
    // Return empty list if query is empty or too short
    if (!$query || strlen($query) < 1) {
        return response()->json([
            'results' => [],
            'execution_time' => 0
        ]);
    }

    // Search database for words starting with $query
    $suggestions = Dictionary::select('id', 'word', 'meaning')
    ->where('word', 'LIKE', "%{$query}%")
    ->orderByRaw("
        CASE 
            WHEN word = ? THEN 1
            WHEN word LIKE ? AND word NOT LIKE '% %' THEN 2
            WHEN word LIKE ? THEN 3
            ELSE 4
        END
    ", [$query, "{$query}%", "{$query}%"])
    ->orderBy('word', 'ASC')
    ->limit(5)
    ->get();

    $executionTime = round((microtime(true) - $startTime) * 1000, 2);

    // Returning an Eloquent collection automatically returns JSON (HTTP 200)
    return response()->json([
        'results' => $suggestions,
        'execution_time' => $executionTime
    ]);
    // return response()->json($suggestions);
    // // Fetch the first matching record safely
    // $entry = Dictionary::where("word", "verbose")->limit(5)->get();

    // if (!$entry) {
    //     return response('Word not found', 404);
    // }

    // // Must use 'return' here
    // return response($entry, 200);
})->middleware(['auth', 'verified'])->name('search');


Route::get('stats', function () {
    $TotalWords = Dictionary::count();
    return Inertia::render('Stats', ["TotalWords" => $TotalWords]);
})->middleware(['auth', 'verified'])->name('stats');

Route::get('history', function () {
    return Inertia::render('History');
})->middleware(['auth', 'verified'])->name('history');

Route::get('favourite', function () {
    return Inertia::render('Favourite');
})->middleware(['auth', 'verified'])->name('favourite');

Route::get('/api', function () {
    $data = Dictionary::select()->where("word","verbose")->limit(1)->get();
    if(count($data)){
    //     echo "<pre>";
    //     echo "Word: " . $data[0]->word;
    //     echo "<br>";
    //     echo "Meaning: " . $data[0]->meaning;
    //     echo "</pre>";
    }
    return view("apiPage", ["data" => $data]);
})->name('api');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
