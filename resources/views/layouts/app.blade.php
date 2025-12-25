<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title')</title>

    <!-- Styles -->
    <link type="text/css" rel="stylesheet" href="{{ mix('css/app.css') }}">

    <!-- favicon -->
    <link rel="icon" href="{{ URL::asset('images/favicon.svg') }}" type="image/x-icon"/>

</head>
<body>
    <div id="app">
        @include('partials._header')

        <main class="mt-5 py-5 mt-3">
            @yield('content')
        </main>

        @include('partials._footer')
    </div>
    <script src="{{ mix('js/app.js') }}"></script>

    <!-- App scripts -->
    @stack('after-scripts')
</body>
</html>
