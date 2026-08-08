<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Dictionary;


Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('search', function () {
    // return Inertia::render('Dashboard');
    $data = Dictionary::select()->where("word","verbose")->limit(1)->get();

    response($data[0]->word, 200);
})->middleware(['auth', 'verified'])->name('searc');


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
