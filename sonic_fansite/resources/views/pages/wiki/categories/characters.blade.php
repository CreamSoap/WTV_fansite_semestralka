@extends('layouts.app')

@section('title', $category->name . ' - Wiki - Sonic Fansite')

@section('content')
    <section id="about_wiki">
        <h2>{{ $category->name }}</h2>

        <p style="text-align: center;">{{ $category->description }}</p>

        @forelse ($category->pages as $page)
            <p>
                <a
                    href="{{ route('wiki.show', ['file_path' => $page->file_path]) }}"
                    title="{{ $page->summary }}"
                >
                    {{ $page->title }}
                </a>
            </p>
        @empty
            <p>There are no articles in this category yet.</p>
        @endforelse
    </section>
@endsection

@section('panels')
    @include('partials.side-panels')
@endsection