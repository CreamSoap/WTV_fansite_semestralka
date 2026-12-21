@extends('layouts.app')

@push('styles')
    <link href="{{ asset('src/css/flickity.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('src/js/flickity.pkgd.js') }}"></script>
@endpush

@section('title', $page->title . ' - Wiki - Sonic Fansite')

@section('content')
    <section id="character_about">
        <div id="section_about_text">

            <h2>{{ $page->title }}</h2>

            {!! $introHtml !!}

            @if ($hasAudio)
                <audio controls>
                    <source
                        src="{{ asset($audioRelativePath) }}"
                        type="audio/mpeg"
                    >
                    Your browser does not support the audio element.
                </audio>
            @endif

            <h3>History</h3>
            <hr>

            {!! $historyHtml !!}

            @if (count($galleryItems) > 0)
                <h3>Gallery</h3>
                <hr>
            @endif

        </div>

        @if (count($galleryItems) > 0)
            <div
                class="gallery js-flickity"
                data-flickity-options='{"wrapAround":true}'
            >
                @foreach ($galleryItems as $item)
                    <div
                        class="gallery-img"
                        id="{{ $page->file_path }}_gallery_{{ $loop->iteration }}"
                        style="background-image: url('{{ asset($item['path']) }}')"
                    >
                        <div>
                            <p>{{ $item['title'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </section>
@endsection

@section('panels')
    @include('partials.side-panels')
@endsection