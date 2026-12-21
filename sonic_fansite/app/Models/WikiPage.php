<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WikiPage extends Model
{
    protected $fillable = [
        'title',
        'file_path',
        'summary',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            WikiCategory::class,
            'wiki_pages_categories',
            'page_id',
            'category_id'
        );
    }
}