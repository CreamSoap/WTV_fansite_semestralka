<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
    protected $fillable = [
        'link',
        'platform',
        'title',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'clicks' => 'integer',
    ];
}