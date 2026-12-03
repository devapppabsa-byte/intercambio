<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a2016">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col">
    <a class="skip-link" href="#main">Saltar al contenido</a>

    @include('partials.particles')

    @include('partials.site-header')

    @include('partials.status')

    <main id="main" class="app-main flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
