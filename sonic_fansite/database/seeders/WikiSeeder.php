<?php

namespace Database\Seeders;

use App\Models\WikiCategory;
use App\Models\WikiPage;
use Illuminate\Database\Seeder;

class WikiSeeder extends Seeder
{
    public function run(): void
    {
        // Create the Characters category.
        $category = WikiCategory::firstOrCreate(
            [
                'file_path' => 'characters',
            ],
            [
                'name' => 'Characters',
                'description' => 'Articles about characters from the Sonic the Hedgehog series.',
            ]
        );

        // Define the Wiki articles.
        $pages = [
            [
                'title' => 'Sonic the Hedgehog',
                'file_path' => 'sonic',
                'summary' => 'Information about Sonic the Hedgehog.',
            ],
            [
                'title' => 'Dr. Eggman',
                'file_path' => 'eggman',
                'summary' => 'Information about Dr. Eggman.',
            ],
            [
                'title' => 'Miles "Tails" Prower',
                'file_path' => 'tails',
                'summary' => 'Information about Miles "Tails" Prower.',
            ],
            [
                'title' => 'Amy Rose',
                'file_path' => 'amy',
                'summary' => 'Information about Amy Rose.',
            ],
            [
                'title' => 'Shadow the Hedgehog',
                'file_path' => 'shadow',
                'summary' => 'Information about Shadow the Hedgehog.',
            ],
        ];

        // Create the articles and connect them to Characters.
        foreach ($pages as $pageData) {

            $page = WikiPage::firstOrCreate(
                [
                    'file_path' => $pageData['file_path'],
                ],
                [
                    'title' => $pageData['title'],
                    'summary' => $pageData['summary'],
                ]
            );

            $page->categories()->syncWithoutDetaching([
                $category->id,
            ]);
        }
    }
}