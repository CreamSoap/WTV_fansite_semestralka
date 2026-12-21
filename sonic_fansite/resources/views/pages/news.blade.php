
@extends('layouts.app')

@section('title', 'News - Sonic Fansite')

@push('styles')
<style>
    #news_box {
        background-color: rgba(0,0,0,0.8);
        width: 80%;
        min-height: 100px;
        border: #8a0303 solid 2px;
        padding: 0 20px;
        margin: auto;
    }

    #news_box h3 {
        text-align: center;
        margin: 20px;
    }
</style>
@endpush

@section('content')

    <section id="about">
        <h2>Latest news</h2>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet. Duis sagittis ipsum.</p>
        <div id="news_box">
            <h3>Lorem ipsum dolor sit amet</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet.</p>
        </div>
    </section>

@endsection

@section('panels')
    @include('partials.side-panels')
@endsection
