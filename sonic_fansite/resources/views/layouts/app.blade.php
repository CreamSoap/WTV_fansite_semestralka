
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sonic Fansite')</title>

    <link href="{{ asset('style.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>

    <article>

        @include('partials.header')

        @include('partials.navigation')

        @yield('content')

        @yield('panels')

        @include('partials.footer')

    </article>

    @stack('scripts')

</body>
</html>
