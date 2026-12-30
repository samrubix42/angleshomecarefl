<div>
    <x-page-banner title="Contact Us" />

    <section class="section">
        <div class="container-site grid grid-cols-1 gap-12 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-xl border border-line bg-panel p-6 sm:p-10">
                <p class="mb-3 text-sm font-bold tracking-[0.2em] text-gold uppercase">Get in touch with us</p>
                <h2 class="text-3xl sm:text-4xl">Connect with us</h2>
                <span class="mt-5 block h-1 w-20 rounded-full bg-gold-gradient"></span>
                <p class="mt-6 text-[15px]">Call us or fill this form and we will contact you shortly!</p>


                <div class="mt-8"><livewire:contact-form id-prefix="contact" /></div>
            </div>

            <div class="space-y-5">
                @php
                    $cards = [
                        ['label' => 'Call Now', 'value' => config('site.phone'), 'href' => 'tel:'.config('site.phone_href'), 'icon' => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/>'],
                        ['label' => 'Email Now', 'value' => config('site.email'), 'href' => 'mailto:'.config('site.email'), 'icon' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>'],
                        ['label' => 'Visit Now', 'value' => config('site.address'), 'href' => 'https://maps.google.com/?q='.urlencode(config('site.address')), 'icon' => '<path d="M12 21s-7-6.1-7-11a7 7 0 1 1 14 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>'],
                    ];
                @endphp

                @foreach ($cards as $card)
                    <a wire:key="card-{{ $loop->index }}" href="{{ $card['href'] }}" @if (str_starts_with($card['href'], 'http')) target="_blank" rel="noopener" @endif
                        class="group flex items-center gap-5 rounded-xl border border-line bg-panel p-6 transition hover:border-gold/60">
                        <span class="bg-gold-gradient grid size-14 shrink-0 place-items-center rounded-full text-white transition group-hover:scale-110">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $card['icon'] !!}</svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-gold">{{ $card['label'] }}</span>
                            <span class="mt-1 block font-bold break-words text-white">{{ $card['value'] }}</span>
                        </span>
                    </a>
                @endforeach

                <div class="rounded-xl border border-line bg-panel p-6">
                    <h2 class="text-lg">Opening Hours</h2>
                    <dl class="mt-3 divide-y divide-line text-sm">
                        @foreach (config('site.hours') as $day => $time)
                            <div wire:key="hours-{{ $loop->index }}" class="flex justify-between gap-4 py-2.5">
                                <dt>{{ $day }}</dt>
                                <dd class="text-white">{{ $time }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <section aria-label="Map" class="border-t border-line">
        <iframe src="{{ config('site.map_embed') }}" title="Map to Angels Home Care, Mount Dora, Florida"
            class="block h-[420px] w-full grayscale-[0.3] invert-[0.9] hue-rotate-180" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </section>
</div>
