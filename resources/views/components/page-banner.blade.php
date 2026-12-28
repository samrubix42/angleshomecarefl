@props([
    'title',
    'crumbs' => [],
    'image' => 'images/slide-2.jpg',
])

<section class="relative isolate overflow-hidden">
    <img src="{{ asset($image) }}" alt="" class="absolute inset-0 -z-20 size-full object-cover" fetchpriority="high">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black via-black/85 to-black/50"></div>

    <div class="container-site py-20 sm:py-28">
        <h1 class="max-w-3xl text-3xl leading-tight sm:text-5xl">{{ $title }}</h1>
        <nav aria-label="Breadcrumb" class="mt-5">
            <ol class="flex flex-wrap items-center gap-2 text-sm">
                <li><a wire:navigate href="{{ route('home') }}" class="text-gold hover:underline">Home</a></li>
                @foreach ($crumbs as $label => $url)
                    <li aria-hidden="true" class="text-neutral-500">/</li>
                    <li><a wire:navigate href="{{ $url }}" class="text-gold hover:underline">{{ $label }}</a></li>
                @endforeach
                <li aria-hidden="true" class="text-neutral-500">/</li>
                <li aria-current="page" class="text-white">{{ $title }}</li>
            </ol>
        </nav>
    </div>
    <div class="absolute inset-x-0 bottom-0 h-1 bg-gold-gradient"></div>
</section>
