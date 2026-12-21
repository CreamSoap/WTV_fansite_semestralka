<?php

namespace App\Http\Controllers;

use App\Models\NewsItem;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // Display the news page.
    public function index(Request $request)
    {
        // Number of posts displayed and retained per platform.
        $platformSettings = [
            'twitter' => [
                'per_page' => 3,
                'max_items' => 9,
            ],
            'instagram' => [
                'per_page' => 3,
                'max_items' => 9,
            ],
            'youtube' => [
                'per_page' => 2,
                'max_items' => 6,
            ],
        ];

        // Calculate the total number of pages.
        $totalPages = 1;

        foreach ($platformSettings as $platform => $settings) {

            $count = NewsItem::where('platform', $platform)->count();

            $count = min($count, $settings['max_items']);

            $platformPages = (int) ceil(
                $count / $settings['per_page']
            );

            $totalPages = max($totalPages, $platformPages);
        }

        // Get the requested page.
        $currentPage = max(
            1,
            (int) $request->query('page', 1)
        );

        $currentPage = min($currentPage, $totalPages);

        // Retrieve the posts for each platform.
        $newsByPlatform = [];

        foreach ($platformSettings as $platform => $settings) {

            $newsByPlatform[$platform] = NewsItem::where('platform', $platform)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->skip(($currentPage - 1) * $settings['per_page'])
                ->take($settings['per_page'])
                ->get();
        }

        // Prepare YouTube embed URLs.
        foreach ($newsByPlatform['youtube'] as $item) {

            $parts = parse_url($item->link);

            $host = strtolower($parts['host'] ?? '');

            $videoId = null;

            if (in_array($host, [
                'youtube.com',
                'www.youtube.com',
                'm.youtube.com'
            ], true)) {

                parse_str($parts['query'] ?? '', $queryParameters);

                $videoId = $queryParameters['v'] ?? null;
            }
            elseif ($host === 'youtu.be') {

                $videoId = trim($parts['path'] ?? '', '/');
            }

            if (
                is_string($videoId) &&
                preg_match('/\A[A-Za-z0-9_-]{11}\z/', $videoId)
            ) {
                $item->embed_url = 'https://www.youtube.com/embed/' . $videoId;
            } else {
                $item->embed_url = null;
            }
        }

        return view('pages.news', compact(
            'newsByPlatform',
            'currentPage',
            'totalPages'
        ));
    }
}