<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sentiment extends Model
{
    protected $fillable = [
        'review',
        'sentiment',
        'score',
        'predicted',
        'aspect'
    ];
}