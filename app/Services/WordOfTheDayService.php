<?php

namespace App\Services;

use App\Models\Dictionary;
use App\Models\WordOfTheDay;
use Carbon\Carbon;

class WordOfTheDayService
{
    public function getOrGenerateForToday(): ?WordOfTheDay
    {
        $today = Carbon::today()->toDateString();

        $record = WordOfTheDay::with('dictionary')->where('date', $today)->first();

        if ($record) {
            return $record;
        }

        $usedWordIds = WordOfTheDay::pluck('dictionary_id')->toArray();

        $word = Dictionary::whereNotIn('id', $usedWordIds)
            ->inRandomOrder()
            ->first();

        if (!$word) {
            $word = Dictionary::inRandomOrder()->first();
        }

        if (!$word) {
            return null;
        }

        return WordOfTheDay::create([
            'dictionary_id' => $word->id,
            'date' => $today,
        ])->load('dictionary');
    }
}