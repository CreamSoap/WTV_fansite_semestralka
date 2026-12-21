<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WikiCategory;
use App\Models\WikiPage;

class WikiSeeder extends Seeder
{
    public function run(): void
    {
        // Create or update the Characters category.
        $characters = WikiCategory::updateOrCreate(
            ['file_path' => 'characters'],
            [
                'name' => 'Characters',
                'description' => 'Articles about characters from the Sonic the Hedgehog series.',
            ]
        );

        // Create or update the Sonic article.
        $sonic = WikiPage::updateOrCreate(
            ['file_path' => 'sonic'],
            [
                'title' => 'Sonic the Hedgehog',
                'summary' => 'Information about Sonic the Hedgehog.',
            ]
        );

        // Connect Sonic to the Characters category.
        $sonic->categories()->syncWithoutDetaching([
            $characters->id,
        ]);
    }
}