<x-layouts.app :title="$service['title']" :description="$service['title'].' in Mount Dora, FL: '.implode(', ', array_slice($service['items'], 0, 4)).'.'">
    <x-page-banner :title="$service['title']" :crumbs="['Services' => route('services.index')]" :image="$service['image']" />

    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-[1fr_340px]">
            <article>
                <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="aspect-[16/9] w-full rounded-xl object-cover" width="900" height="506">

                <h2 class="mt-10 text-3xl sm:text-4xl">{{ $service['title'] }}</h2>
                <span class="mt-5 block h-1 w-20 rounded-full bg-gold-gradient"></span>

                <ul class="mt-8 grid gap-4 sm:grid-cols-2">
                    @foreach ($service['items'] as $item)
                        <li class="flex gap-3 rounded-xl border border-line bg-panel p-5">
                            <span class="bg-gold-gradient grid size-7 shrink-0 place-items-center rounded-full text-white">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
                            </span>
                            <span class="text-[15px] leading-7 text-neutral-200">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                <nav aria-label="All services" class="rounded-xl border border-line bg-panel p-6">
                    <h2 class="text-xl">All Services</h2>
                    <span class="mt-3 mb-4 block h-0.5 w-12 bg-gold-gradient"></span>
                    <ul class="space-y-1">
                        @foreach (config('site.services') as $s => $item)
                            <li>
                                <a href="{{ route('services.show', $s) }}" @if ($s === $slug) aria-current="page" @endif
                                    @class(['flex items-center justify-between gap-3 rounded-lg px-4 py-3 text-sm transition', 'bg-gold-gradient font-semibold text-white' => $s === $slug, 'hover:bg-white/5 hover:text-gold' => $s !== $slug])>
                                    {{ $item['title'] }}
                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="rounded-xl border border-gold/40 bg-ink p-6 text-center">
                    <h2 class="text-xl">Need help today?</h2>
                    <p class="mt-3 text-sm leading-7">Call us or fill out the form and we will contact you shortly.</p>
                    <a href="tel:{{ config('site.phone_href') }}" class="btn-gold mt-5 w-full">{{ config('site.phone') }}</a>
                    <a href="{{ route('contact') }}" class="mt-3 block text-sm font-semibold text-gold hover:underline">Send a message</a>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
