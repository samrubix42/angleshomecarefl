@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ $title ?? 'Admin' }} · {{ config('site.short_name') }}</title>
        <link rel="icon" href="{{ asset('images/logo.webp') }}" type="image/webp">

        @livewireStyles
        @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    </head>
    <body class="flex min-h-full items-center justify-center px-4 py-12">
        {{ $slot }}

        @livewireScriptConfig
    </body>
</html>
