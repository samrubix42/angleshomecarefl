@php
    // One simple line icon per reason, in the same order as config('site.why_choose_us').
    $icons = [
        '<path d="M9 12h6M12 9v6"/><rect x="3" y="3" width="18" height="18" rx="4"/>',
        '<path d="M12 21s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.5-8 11-8 11z"/>',
        '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        '<path d="M3 12h4l2-5 4 10 2-5h6"/>',
        '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6.5 6.5 0 0 1 3.5 6"/>',
    ];
@endphp

<section class="section bg-panel">
    <div class="container-site">
        <x-section-heading eyebrow="Our Promise" title="Why Choose Us?">
            We provide compassionate, personalized care that ensures your loved ones receive the support they deserve. With experienced
            caregivers, flexible scheduling, and a wide range of services, we’re committed to improving quality of life and offering
            peace of mind every step of the way.
        </x-section-heading>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('site.why_choose_us') as $i => $reason)
                <div class="group rounded-xl border border-line bg-ink p-8 text-center transition hover:-translate-y-1 hover:border-gold/60">
                    <span class="bg-gold-gradient mx-auto grid size-16 place-items-center rounded-full text-white shadow-lg transition group-hover:scale-110">
                        <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$i] ?? $icons[0] !!}</svg>
                    </span>
                    <h3 class="mt-6 text-xl leading-snug">{{ $reason['title'] }}</h3>
                    <p class="mt-4 text-[15px] leading-7">{{ $reason['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
