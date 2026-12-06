<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @php($applicationName = \App\Support\SiteData::applicationName())
        <title inertia>{{ $applicationName }}</title>
        <meta name="application-name" content="{{ $applicationName }}">
        <meta property="og:site_name" content="{{ $applicationName }}">
        <meta name="apple-mobile-web-app-title" content="{{ $applicationName }}">

        @php($faviconUrl = \App\Support\SiteData::faviconUrl())
        @if ($faviconUrl)
            <link rel="icon" href="{{ $faviconUrl }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @viteReactRefresh
        @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
