<?php

namespace Database\Seeders;

use App\Models\NewsItem;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        // News entries from the project's SQL export.
        $newsItems = [

            // TWITTER

            [
                'link' => 'https://x.com/sonic_hedgehog/status/2131116853678506259',
                'platform' => 'twitter',
                'title' => 'Sonic 4 Movie-Inspired Merchandise',
                'published_at' => '2026-12-10 00:00:00',
            ],
            [
                'link' => 'https://x.com/sonic_hedgehog/status/2133246066598305845',
                'platform' => 'twitter',
                'title' => 'How Sonic and Knuckles Lock-On Technology Was Invented',
                'published_at' => '2026-12-16 00:00:00',
            ],
            [
                'link' => 'https://x.com/sonic_hedgehog/status/2133608161835622491',
                'platform' => 'twitter',
                'title' => 'TailsTube #17 - Chaotix Call-In',
                'published_at' => '2026-12-17 00:00:00',
            ],
            [
                'link' => 'https://x.com/sonic_hedgehog/status/2134076249463210085',
                'platform' => 'twitter',
                'title' => 'Some Things Change, Some Stay the Same - Happy Holidays',
                'published_at' => '2026-12-19 00:00:00',
            ],
            [
                'link' => 'https://x.com/sonic_hedgehog/status/2130673362741661963',
                'platform' => 'twitter',
                'title' => 'Sonic the Hedgehog 4 - Official Poster',
                'published_at' => '2026-12-09 14:38:00',
            ],
            [
                'link' => 'https://x.com/sonic_hedgehog/status/2130672000968307015',
                'platform' => 'twitter',
                'title' => 'Sonic the Hedgehog 4 - Official Trailer',
                'published_at' => '2026-12-09 14:32:00',
            ],
            [
                'link' => 'https://x.com/sonic_hedgehog/status/2128942546827010315',
                'platform' => 'twitter',
                'title' => 'Interview with Sonic Racing: CrossWorlds Creative Director',
                'published_at' => '2026-12-04 20:00:00',
            ],
            [
                'link' => 'https://x.com/SonicMovie/status/2130663349147058612',
                'platform' => 'twitter',
                'title' => 'Sonic Movie 4 First Major Trailer',
                'published_at' => '2026-12-09 00:00:00',
            ],
            [
                'link' => 'https://x.com/SonicMovie/status/2130754403191964002',
                'platform' => 'twitter',
                'title' => 'Sonic Movie 4 Cast Talks About the Movie',
                'published_at' => '2026-12-10 00:00:00',
            ],


            // INSTAGRAM

            [
                'link' => 'https://www.instagram.com/p/DguvUDuTJM8/',
                'platform' => 'instagram',
                'title' => 'Sonic Movie: Rewrite Some History',
                'published_at' => '2026-12-09 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/DguwEfzz8sp/',
                'platform' => 'instagram',
                'title' => 'Sonic Movie: The Most High-Speed Adventure Yet',
                'published_at' => '2026-12-09 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/DgvYzziT6A-/',
                'platform' => 'instagram',
                'title' => 'Sonic Movie: Watch the Sonic Movie 4 Trailer',
                'published_at' => '2026-12-09 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/Dgxov_lz2kg/',
                'platform' => 'instagram',
                'title' => 'Sonic Movie: Look Alive, Sonic Fans',
                'published_at' => '2026-12-10 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/Dgx9rEHFVWy/',
                'platform' => 'instagram',
                'title' => 'Sonic 4 Movie-Inspired Merchandise',
                'published_at' => '2026-12-10 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/Dg0U08sDHfS/',
                'platform' => 'instagram',
                'title' => 'Sonic Decal Contest Winners',
                'published_at' => '2026-12-11 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/DgsfMLOT43y/',
                'platform' => 'instagram',
                'title' => 'Sonic Movie 4 - IMAX Announcement',
                'published_at' => '2026-12-08 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/Dgsz2PGvBt5/',
                'platform' => 'instagram',
                'title' => 'Sonic Movie 4 - Trailer Announcement',
                'published_at' => '2026-12-08 00:00:00',
            ],
            [
                'link' => 'https://www.instagram.com/p/DWESH8lk3Oa/',
                'platform' => 'instagram',
                'title' => 'Sonic Movie 4 - The Countdown to Chaos',
                'published_at' => '2026-03-19 00:00:00',
            ],


            // YOUTUBE

            [
                'link' => 'https://www.youtube.com/watch?v=UIJxb4A1eag',
                'platform' => 'youtube',
                'title' => 'Sonic x McLaren Racing: Beyond Fast - Episode 2',
                'published_at' => '2026-11-24 00:00:00',
            ],
            [
                'link' => 'https://www.youtube.com/watch?v=ZwAKpK39-r0',
                'platform' => 'youtube',
                'title' => 'Sonic x McLaren Racing: Beyond Fast - Episode 3',
                'published_at' => '2026-11-26 00:00:00',
            ],
            [
                'link' => 'https://www.youtube.com/watch?v=Je0qs6KKiKA',
                'platform' => 'youtube',
                'title' => 'Webbers Wasabi - Episode 2',
                'published_at' => '2026-12-04 00:00:00',
            ],
            [
                'link' => 'https://www.youtube.com/watch?v=joZoE9jMSHc',
                'platform' => 'youtube',
                'title' => "Sonic's First Chili Dog",
                'published_at' => '2026-12-10 00:00:00',
            ],
            [
                'link' => 'https://www.youtube.com/watch?v=DM3X4UBI1aE',
                'platform' => 'youtube',
                'title' => 'How Sonic and Knuckles Lock-On Technology Was Invented',
                'published_at' => '2026-12-16 00:00:00',
            ],
            [
                'link' => 'https://www.youtube.com/watch?v=lPqapAzFoR8',
                'platform' => 'youtube',
                'title' => 'TailsTube #17 - Chaotix Call-In',
                'published_at' => '2026-12-17 00:00:00',
            ],

        ];

        // Insert news entries without creating duplicates.
        foreach ($newsItems as $item) {

            NewsItem::firstOrCreate(
                [
                    'link' => $item['link'],
                ],
                [
                    'platform' => $item['platform'],
                    'title' => $item['title'],
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}