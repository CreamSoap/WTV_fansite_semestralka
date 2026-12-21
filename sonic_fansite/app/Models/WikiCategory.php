<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WikiCategory extends Model
{
    protected $fillable = [
        'name',
        'file_path',
        'description',
    ];

    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(
            WikiPage::class,
            'wiki_pages_categories',
            'category_id',
            'page_id'
        );
    }
}