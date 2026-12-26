<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'room_number',
        'reviewer_name',
        'rating',
        'comment',
        'source',
        'source_review_date',
    ];
}