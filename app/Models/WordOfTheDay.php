<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WordOfTheDay extends Model
{   
    protected $table = 'word_of_the_days';
    protected $fillable = ['dictionary_id', 'date'];

    public function dictionary(): BelongsTo
    {
        return $this->belongsTo(Dictionary::class);
    }
}