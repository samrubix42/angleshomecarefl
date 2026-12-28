@props(['blog'])

@php($date = $blog->date())

<article {{ $attributes->class('group relative flex flex-col overflow-hidden rounded-xl border border-line bg-panel transition duration-300 hover:-translate-y-1 hover:border-gold/60') }}>
    <a wire:navigate href="{{ route('blogs.show', $blog->slug) }}" class="relative block aspect-[16/10] overflow-hidden" tabindex="-1" aria-hidden="true">
        <img src="{{ $blog->imageUrl() }}" alt="" loading="lazy" width="600" height="375"
            class="size-full object-cover transition duration-700 group-hover:scale-105">
        <span class="bg-gold-gradient absolute top-4 left-4 rounded-lg px-3 py-2 text-center leading-none font-bold text-white shadow-lg" style="text-shadow: 0 1px 2px rgb(0 0 0 / .35)">
            <span class="block text-xl">{{ $date->format('d') }}</span>
            <span class="block text-xs uppercase">{{ $date->format('M') }}</span>
        </span>
    </a>
    <div class="flex flex-1 flex-col p-6">
        @if ($category = $blog->visibleCategory())
            <p class="mb-2 text-xs font-semibold tracking-wide text-gold uppercase">{{ $category->title }}</p>
        @endif
        <h3 class="text-lg leading-snug">
            <a wire:navigate href="{{ route('blogs.show', $blog->slug) }}" class="hover:text-gold">{{ $blog->title }}</a>
        </h3>
        <p class="mt-3 mb-6 text-sm leading-7">{{ $blog->metaDescription() }}</p>
        <a wire:navigate href="{{ route('blogs.show', $blog->slug) }}" class="mt-auto inline-flex items-center gap-2 text-sm font-semibold text-gold hover:gap-3 transition-all">
            View Details <span class="sr-only">: {{ $blog->title }}</span>
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</article>
