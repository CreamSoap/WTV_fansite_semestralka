@extends('layouts.app')

@section('title', 'Wiki - Sonic Fansite')

@section('content')
    <section id="about_wiki">
        <h2>Wiki</h2>

        <p style="text-align: center;">
            Welcome to the Sonic Wiki! Here you can explore information about the Sonic universe, including its characters, games, locations and other topics.
        </p>

        <p style="text-align: center;">
            Browse the available articles to learn more about the world of Sonic.
        </p>

        <form role="search" method="GET" action="{{ route('wiki.index') }}">
            <input
                type="search"
                id="wiki-search"
                name="search"
                class="searchbar"
                placeholder="Search the Wiki..."
                value="{{ $search }}"
            >
        </form>

        @if ($search !== '')
            <h3 style="text-align: center;">
                Search results for "{{ $search }}"
            </h3>

            @forelse ($pages as $page)
                <p>
                    <a
                        href="{{ route('wiki.show', ['file_path' => $page->file_path]) }}"
                        title="{{ $page->summary }}"
                    >
                        {{ $page->title }}
                    </a>
                </p>
            @empty
                <p>No articles matching your search were found.</p>
            @endforelse
        @endif

        <h3 style="text-align: center;">Categories</h3>

        @forelse ($categories as $category)
            <p>
                <a
                    href="{{ route('wiki.category', ['file_path' => $category->file_path]) }}"
                    title="{{ $category->description }}"
                >
                    {{ $category->name }}
                </a>
            </p>
        @empty
            <p>No Wiki categories are available yet.</p>
        @endforelse
    </section>
@endsection

@section('panels')
    @include('partials.side-panels')
@endsection