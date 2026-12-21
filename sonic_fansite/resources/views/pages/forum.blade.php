
@extends('layouts.app')

@section('title', 'Forum - Sonic Fansite')

@push('styles')
<style>
    p {
        text-align: center;
    }
</style>
@endpush

@section('content')

    <section id="about">
        <h2>Forum</h2>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet.</p>
    </section>


@endsection

@section('panels')
    @include('partials.side-panels')
@endsection
