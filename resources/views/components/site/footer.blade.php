<footer class="border-t border-white/5 bg-black">
    <div class="container-site grid gap-12 py-16 sm:grid-cols-2 lg:grid-cols-[1.3fr_0.8fr_1.2fr_1.1fr]">
        <div>
            <a wire:navigate href="{{ route('home') }}" aria-label="{{ config('site.name') }} home">
                <img src="{{ asset('images/logo.webp') }}" alt="{{ config('site.name') }}" class="h-20 w-auto" width="150" height="80" loading="lazy">
            </a>
            <p class="mt-5 text-sm text-gold italic">Lic.: # {{ config('site.license') }}</p>
            <p class="mt-3 text-sm leading-7">{{ config('site.tagline') }}</p>
            <ul class="mt-6 flex gap-2">
                @foreach (config('site.socials') as $network => $url)
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network === 'x' ? 'X (Twitter)' : $network) }}"
                            class="grid size-9 place-items-center rounded-full bg-panel text-white transition hover:bg-gold hover:text-black">
                            <x-brand-icon :name="$network" class="size-4" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="text-lg">Quick Links</h2>
            <span class="mt-3 mb-5 block h-0.5 w-12 bg-gold-gradient"></span>
            <ul class="space-y-3 text-sm">
                <li><a wire:navigate href="{{ route('home') }}" class="hover:text-gold">Home</a></li>
                <li><a wire:navigate href="{{ route('about') }}" class="hover:text-gold">About Us</a></li>
                <li><a wire:navigate href="{{ route('services.index') }}" class="hover:text-gold">Services</a></li>
                <li><a wire:navigate href="{{ route('blogs.index') }}" class="hover:text-gold">Blogs</a></li>
                <li><a wire:navigate href="{{ route('careers.index') }}" class="hover:text-gold">Careers</a></li>
                <li><a wire:navigate href="{{ route('contact') }}" class="hover:text-gold">Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-lg">Services</h2>
            <span class="mt-3 mb-5 block h-0.5 w-12 bg-gold-gradient"></span>
            <ul class="space-y-3 text-sm">
                @foreach (config('site.services') as $slug => $service)
                    <li><a wire:navigate href="{{ route('services.show', $slug) }}" class="hover:text-gold">{{ $service['title'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="text-lg">Opening Hours</h2>
            <span class="mt-3 mb-5 block h-0.5 w-12 bg-gold-gradient"></span>
            <dl class="divide-y divide-line text-sm">
                @foreach (config('site.hours') as $day => $time)
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt>{{ $day }}</dt>
                        <dd @class(['text-white' => $time !== 'Closed', 'text-neutral-500' => $time === 'Closed'])>{{ $time }}</dd>
                    </div>
                @endforeach
            </dl>
            <ul class="mt-6 space-y-3 text-sm">
                <li><a href="tel:{{ config('site.phone_href') }}" class="hover:text-gold">{{ config('site.phone') }}</a></li>
                <li><a href="mailto:{{ config('site.email') }}" class="break-all hover:text-gold">{{ config('site.email') }}</a></li>
                <li>{{ config('site.address') }}</li>
            </ul>
        </div>
    </div>

    <div class="bg-gold-gradient py-3 text-center text-sm font-medium text-white" style="text-shadow: 0 1px 2px rgb(0 0 0 / .35)">
        <div class="container-site">
            &copy; {{ date('Y') }} {{ config('site.name') }}. All Rights Reserved. Website by
            <a href="https://www.techonika.com" target="_blank" rel="noopener" class="font-semibold underline-offset-2 hover:underline">Techonika</a>
        </div>
    </div>
</footer>
