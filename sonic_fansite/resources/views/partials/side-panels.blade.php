<aside id="most_visited">
    <h2>Popular on wiki</h2>

    <div style="text-align: center;">
        @foreach ($mostVisitedWikiPages as $page)
            <a href="{{ route('wiki.show', ['file_path' => $page->file_path]) }}">
                {{ $page->title }}
            </a>
        @endforeach

        @for ($i = $mostVisitedWikiPages->count(); $i < 8; $i++)
            <a href="#">PLACEHOLDER</a>
        @endfor
    </div>
</aside>

<aside id="popular_forum">
    <h2>Popular on forum</h2>
    <div style="text-align: center;">
        <a href="#">Placeholder forum</a>
        <a href="#">Placeholder forum</a>
        <a href="#">Placeholder forum</a>
        <a href="#">Placeholder forum</a>
        <a href="#">Placeholder forum</a>
        <a href="#">Placeholder forum</a>
        <a href="#">Placeholder forum</a>
        <a href="#">Placeholder forum</a>
    </div>
</aside>

<section id="news">
    <h2>Latest news</h2>

    <div class="latest-news-list">

        @foreach ($latestNewsItems as $item)

            <a
                href="{{ $item->link }}"
                target="_blank"
                rel="noopener noreferrer"
                title="{{ $item->title }}"
            >
                {{ $item->title ?? 'Untitled news post' }}
            </a>

        @endforeach

        {{-- Fill remaining positions with placeholders. --}}
        @for ($i = $latestNewsItems->count(); $i < 8; $i++)

            <a href="#">PLACEHOLDER</a>

        @endfor

    </div>
</section>