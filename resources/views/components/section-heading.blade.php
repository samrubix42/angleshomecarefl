@props([
    'eyebrow' => null,
    'title',
    'align' => 'center',
])

<div {{ $attributes->class(['max-w-3xl', 'mx-auto text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <p class="mb-3 text-sm font-bold tracking-[0.2em] text-gold uppercase">{{ $eyebrow }}</p>
    @endif
    <h2 class="text-3xl leading-tight sm:text-4xl">{{ $title }}</h2>
    <span @class(['mt-5 block h-1 w-20 rounded-full bg-gold-gradient', 'mx-auto' => $align === 'center'])></span>
    @if ($slot->isNotEmpty())
        <p class="mt-6 text-[15px] leading-8">{{ $slot }}</p>
    @endif
</div>
