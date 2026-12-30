@php
    $links = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About Us', 'route' => 'about'],
        ['label' => 'Services', 'route' => 'services.index'],
        ['label' => 'Blogs', 'route' => 'blogs.index'],
        ['label' => 'Careers', 'route' => 'careers.index'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];

    $isActive = fn (string $route): bool => match ($route) {
        'services.index' => request()->routeIs('services.*'),
        'blogs.index' => request()->routeIs('blogs.*'),
        'careers.index' => request()->routeIs('careers.*'),
        default => request()->routeIs($route),
    };
@endphp

{{-- Top bar --}}
<div class="bg-gold-gradient text-xs font-semibold text-white sm:text-sm" style="text-shadow: 0 1px 2px rgb(0 0 0 / .35)">
    <div class="container-site flex items-center justify-between gap-4 py-2">
        <ul class="flex flex-wrap items-center gap-x-5 gap-y-1">
            <li>
                <a href="tel:{{ config('site.phone_href') }}" class="inline-flex items-center gap-2 hover:underline">
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
                    <span>Tel: {{ config('site.phone') }}</span>
                </a>
            </li>
            <li class="hidden sm:block">
                <a href="mailto:{{ config('site.email') }}" class="inline-flex items-center gap-2 hover:underline">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    {{ config('site.email') }}
                </a>
            </li>
            <li class="hidden lg:flex items-center gap-2">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.1-7-11a7 7 0 1 1 14 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                {{ config('site.address') }}
            </li>
        </ul>

        <ul class="flex items-center gap-1.5">
            @foreach (config('site.socials') as $network => $url)
                <li>
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network === 'x' ? 'X (Twitter)' : $network) }}"
                        class="grid size-7 place-items-center rounded bg-black text-white transition hover:bg-white hover:text-black">
                        <x-brand-icon :name="$network" class="size-3.5" />
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- Main navigation --}}
<header x-data="{ menu: false, services: false, scrolled: window.scrollY > 10 }"
    @scroll.window.throttle.50ms="scrolled = window.scrollY > 10"
    x-effect="document.body.classList.toggle('overflow-hidden', menu)"
    :class="scrolled && 'shadow-lg'"
    class="sticky top-0 z-50 border-b border-white/5 bg-black/95 backdrop-blur transition-shadow">
    <div class="container-site flex items-center justify-between py-3">
        <a href="{{ route('home') }}" wire:navigate class="shrink-0" aria-label="{{ config('site.name') }} home">
            <img src="{{ asset('images/logo.webp') }}" alt="{{ config('site.name') }}" class="h-14 w-auto sm:h-16" width="120" height="64">
        </a>

        {{-- Desktop --}}
        <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex items-center gap-1">
                @foreach ($links as $link)
                    @if ($link['route'] === 'services.index')
                        <li class="group relative">
                            <a href="{{ route($link['route']) }}" wire:navigate
                                @class(['inline-flex items-center gap-1 rounded-md px-4 py-2 text-[15px] font-semibold transition hover:text-gold', 'text-gold' => $isActive($link['route']), 'text-white' => ! $isActive($link['route'])])>
                                {{ $link['label'] }}
                                <svg class="size-3.5 transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </a>
                            <ul class="invisible absolute top-full left-0 w-80 translate-y-2 rounded-lg border border-line bg-card p-2 opacity-0 shadow-2xl transition group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                                @foreach (config('site.services') as $slug => $service)
                                    <li>
                                        <a href="{{ route('services.show', $slug) }}" wire:navigate
                                            @class(['block rounded-md px-4 py-2.5 text-sm transition hover:bg-white/5 hover:text-gold', 'text-gold' => request()->is('service/'.$slug), 'text-neutral-200' => ! request()->is('service/'.$slug)])>
                                            {{ $service['title'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li>
                            <a href="{{ route($link['route']) }}" wire:navigate @if ($isActive($link['route'])) aria-current="page" @endif
                                @class(['rounded-md px-4 py-2 text-[15px] font-semibold transition hover:text-gold', 'text-gold' => $isActive($link['route']), 'text-white' => ! $isActive($link['route'])])>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <a href="{{ route('contact') }}" @click.prevent="$dispatch('open-contact')" class="btn-gold hidden !px-5 !py-2.5 xl:inline-flex">Get in Touch</a>

        {{-- Mobile toggle --}}
        <button type="button" @click="menu = ! menu" aria-controls="mobile-menu" :aria-expanded="menu" :aria-label="menu ? 'Close menu' : 'Open menu'"
            aria-expanded="false" aria-label="Open menu"
            class="grid size-11 place-items-center rounded-md text-white ring-1 ring-white/15 lg:hidden">
            <svg x-show="! menu" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="menu" x-cloak class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <nav id="mobile-menu" aria-label="Mobile" x-show="menu" x-cloak x-transition.opacity class="max-h-[calc(100dvh-5rem)] overflow-y-auto border-t border-line bg-black lg:hidden">
        <ul class="container-site divide-y divide-line py-2">
            @foreach ($links as $link)
                @if ($link['route'] === 'services.index')
                    <li>
                        <div class="flex items-center justify-between">
                            <a href="{{ route($link['route']) }}" wire:navigate @class(['block py-3 font-semibold', 'text-gold' => $isActive($link['route']), 'text-white' => ! $isActive($link['route'])])>{{ $link['label'] }}</a>
                            <button type="button" @click="services = ! services" aria-controls="mobile-services" :aria-expanded="services" aria-expanded="false" aria-label="Show services"
                                class="grid size-10 place-items-center text-white">
                                <svg :class="services && 'rotate-180'" class="size-4 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                        </div>
                        <ul id="mobile-services" x-show="services" x-collapse x-cloak class="pb-3 pl-4">
                            @foreach (config('site.services') as $slug => $service)
                                <li><a href="{{ route('services.show', $slug) }}" wire:navigate class="block py-2 text-sm text-neutral-300 hover:text-gold">{{ $service['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <li>
                        <a href="{{ route($link['route']) }}" wire:navigate @class(['block py-3 font-semibold', 'text-gold' => $isActive($link['route']), 'text-white' => ! $isActive($link['route'])])>{{ $link['label'] }}</a>
                    </li>
                @endif
            @endforeach
            <li class="py-4">
                <button type="button" @click="menu = false; $dispatch('open-contact')" class="btn-gold w-full">Get in Touch</button>
            </li>
        </ul>
    </nav>
</header>
