@extends('layouts.app')

@section('title', 'News - Sonic Fansite')

@push('styles')
<style>
    #about.news-page {
        padding: 0 3% 20px;
    }
</style>
@endpush

@section('content')

    <section id="about" class="news-page">

        <h2>Latest news</h2>

        <p style="text-align: center;">Follow the latest announcements, videos and updates from Sonic's official social media accounts.</p>

        {{-- TWITTER --}}
        <div class="news-platform">

            <h3 style="text-align: center;">Twitter</h3>

            <div class="news-posts news-posts-twitter">

                @forelse ($newsByPlatform['twitter'] as $item)

                    <div class="news-post">

                        <blockquote class="twitter-tweet">
                            <a href="{{ $item->link }}">
                                View this post on Twitter
                            </a>
                        </blockquote>

                    </div>

                @empty

                    <p>No Twitter posts available.</p>

                @endforelse

            </div>

        </div>


        {{-- INSTAGRAM --}}
        <div class="news-platform">

            <h3 style="text-align: center;">Instagram</h3>

            <div class="news-posts news-posts-instagram">

                @forelse ($newsByPlatform['instagram'] as $item)

                    <div class="news-post">

                        <blockquote
                            class="instagram-media"
                            data-instgrm-permalink="{{ $item->link }}"
                            data-instgrm-version="14"
                            data-instgrm-captioned
                        >
                            <a href="{{ $item->link }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                View this post on Instagram
                            </a>
                        </blockquote>

                    </div>

                @empty

                    <p>No Instagram posts available.</p>

                @endforelse

            </div>

        </div>


        {{-- YOUTUBE --}}
        <div class="news-platform">

            <h3 style="text-align: center;">YouTube</h3>

            <div class="news-posts-youtube">

                @forelse ($newsByPlatform['youtube'] as $item)

                    <div class="news-post">

                        @if ($item->embed_url)

                            <div class="youtube-embed">

                                <iframe
                                    src="{{ $item->embed_url }}"
                                    title="{{ $item->title ?? 'YouTube video' }}"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen
                                    loading="lazy"
                                ></iframe>

                            </div>

                        @else

                            <p>
                                This video cannot be embedded.

                                <a href="{{ $item->link }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Watch on YouTube
                                </a>
                            </p>

                        @endif

                    </div>

                @empty

                    <p>No YouTube videos available.</p>

                @endforelse

            </div>

        </div>


        {{-- PAGINATION --}}
        <div class="news-pagination" role="navigation"
             aria-label="News pagination">

            @if ($currentPage > 1)

                <a href="{{ route('news', ['page' => $currentPage - 1]) }}">
                    Previous page
                </a>

            @else

                <span class="disabled" aria-disabled="true">
                    Previous page
                </span>

            @endif


            <span>
                Page {{ $currentPage }} of {{ $totalPages }}
            </span>


            @if ($currentPage < $totalPages)

                <a href="{{ route('news', ['page' => $currentPage + 1]) }}">
                    Next page
                </a>

            @else

                <span class="disabled" aria-disabled="true">
                    Next page
                </span>

            @endif

        </div>

    </section>

@endsection

@section('panels')
    @include('partials.side-panels')
@endsection

@push('scripts')

    {{-- Twitter embed script --}}
    <script
        async
        src="https://platform.twitter.com/widgets.js"
        charset="utf-8"
    ></script>

    {{-- Instagram embed script --}}
    <script
        async
        src="https://www.instagram.com/embed.js"
    ></script>

@endpush