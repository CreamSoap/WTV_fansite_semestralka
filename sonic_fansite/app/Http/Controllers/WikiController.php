<?php

namespace App\Http\Controllers;

use App\Models\WikiCategory;
use App\Models\WikiPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WikiController extends Controller
{
    // Wiki overview and search
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $categories = WikiCategory::orderBy('name')->get();

        $pages = WikiPage::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->get();

        return view('pages.wiki', compact(
            'categories',
            'pages',
            'search'
        ));
    }

    // Display a category and its articles
    public function category(string $file_path)
    {
        $category = WikiCategory::where('file_path', $file_path)
            ->firstOrFail();

        $category->load([
            'pages' => function ($query) {
                $query->orderBy('title');
            }
        ]);

        $view = 'pages.wiki.categories.' . $category->file_path;

        abort_unless(view()->exists($view), 404);

        return view($view, compact('category'));
    }

    // Display an individual wiki article
    public function show(string $file_path)
    {
        $page = WikiPage::with('categories')
            ->where('file_path', $file_path)
            ->firstOrFail();

        // Ensure file_path is a safe directory/file identifier.
        abort_unless(
            preg_match('/\A[a-zA-Z0-9_-]+\z/', $page->file_path) === 1,
            404
        );

        // Load the article's Markdown text.
        $textPath = public_path("src/txt/{$page->file_path}.md");

        abort_unless(File::isFile($textPath), 404, 'Article text file not found.');

        $markdown = File::get($textPath);

        // Divide the introduction and the remaining content.
        $sections = explode('<!-- AUDIO -->', $markdown, 2);

        abort_unless(
            count($sections) === 2,
            500,
            'The article Markdown file is missing the AUDIO marker.'
        );

        // Divide the history and gallery captions.
        $historyAndGallery = explode('<!-- GALLERY -->', $sections[1], 2);

        abort_unless(
            count($historyAndGallery) === 2,
            500,
            'The article Markdown file is missing the GALLERY marker.'
        );

        // Convert the introduction and history into HTML.
        $introHtml = Str::markdown(trim($sections[0]));
        $historyHtml = Str::markdown(trim($historyAndGallery[0]));

        // Read the gallery titles from the Markdown comments.
        preg_match_all(
            '/<!--\s*IMAGE:\s*(.*?)\s*-->/i',
            $historyAndGallery[1],
            $titleMatches
        );

        $galleryTitles = array_values(array_filter(
            array_map('trim', $titleMatches[1]),
            fn ($title) => $title !== ''
        ));

        // Find all supported gallery images.
        $imageDirectory = public_path("src/img/{$page->file_path}");

        $imageFiles = File::isDirectory($imageDirectory)
            ? File::files($imageDirectory)
            : [];

        $imageFiles = array_values(array_filter(
            $imageFiles,
            function ($file) {
                return in_array(
                    strtolower($file->getExtension()),
                    ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp'],
                    true
                );
            }
        ));

        // Sort naturally: img1, img2, img3, ..., img10.
        usort($imageFiles, function ($a, $b) {
            return strnatcasecmp($a->getFilename(), $b->getFilename());
        });

        // Match each title with its corresponding image.
        $galleryItems = [];

        foreach ($galleryTitles as $index => $title) {
            if (!isset($imageFiles[$index])) {
                break;
            }

            $galleryItems[] = [
                'path' => 'src/img/' . $page->file_path . '/' .
                    $imageFiles[$index]->getFilename(),
                'title' => $title,
            ];
        }

        // Check whether this character has an audio theme.
        $audioRelativePath = "src/mp3/{$page->file_path}.mp3";

        $hasAudio = File::isFile(public_path($audioRelativePath));

        $page->increment('number_visited');

        return view('pages.wiki.articles.show', compact(
            'page',
            'introHtml',
            'historyHtml',
            'galleryItems',
            'audioRelativePath',
            'hasAudio'
        ));
    }
}