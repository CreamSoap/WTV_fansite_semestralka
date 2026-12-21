
@extends('layouts.app')

@section('title', 'About - Sonic Fansite')

@section('content')

    <section id="about_author">
        <h2>About</h2>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet. Duis sagittis ipsum. Praesent mauris. Fusce nec tellus sed augue semper porta.</p>
        <h3 style="text-align:center;">Contacts:</h3>
        <div style="text-align:center;">
            <p>e-mail: omega.end74@gmail.com</p>
        </div>
    </section>


@endsection

@section('panels')
    @include('partials.side-panels')
@endsection
