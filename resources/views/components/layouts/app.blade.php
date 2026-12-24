@props([
    'title' => null,
    'description' => config('site.tagline'),
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ? $title.' | '.config('site.name') : config('site.name') }}</title>
        <meta name="description" content="{{ $description }}">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('site.name') }}">
        <meta property="og:title" content="{{ $title ?? config('site.name') }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ asset('images/slide-1.jpg') }}">

        <link rel="icon" href="{{ asset('images/logo.webp') }}" type="image/webp">
        <link rel="apple-touch-icon" href="{{ asset('images/logo.webp') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:rounded focus:bg-gold focus:px-4 focus:py-2 focus:text-black">Skip to content</a>

        <x-site.header />

        <main id="main">
            {{ $slot }}
        </main>

        <x-site.footer />

        <button type="button" data-to-top aria-label="Back to top"
            class="pointer-events-none fixed right-4 bottom-4 z-40 grid size-11 place-items-center rounded-full bg-panel text-white opacity-0 ring-1 ring-gold/50 transition hover:bg-gold hover:text-black">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>
        </button>
    </body>
</html>
