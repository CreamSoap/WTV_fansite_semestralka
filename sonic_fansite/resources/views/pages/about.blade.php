
@extends('layouts.app')

@section('title', 'About - Sonic Fansite')

@section('content')

    <section id="about_author">
        <h2>About</h2>
        <p>
            This is a fan-made website dedicated to the Sonic the Hedgehog franchise that was created as a project for the KVD/WTV course. Made by Pavel Stuchl and Filip Menhard. It is not affiliated with SEGA or any official Sonic media. The purpose of this site is to provide information, news, and resources for fans of Sonic and his universe.
        </p>
        <h3 style="text-align:center;">E-mails:</h3>
        <div style="text-align:center;">
            <p>stuchlp@students.zcu.cz</p>
            <p>menhard@students.zcu.cz</p>
        </div>
    </section>


@endsection

@section('panels')
    @include('partials.side-panels')
@endsection
