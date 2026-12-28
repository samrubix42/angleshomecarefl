<section class="border-t border-white/5 bg-panel">
    <div class="container-site flex flex-col items-start justify-between gap-6 py-12 md:flex-row md:items-center">
        <div>
            <h2 class="text-2xl sm:text-3xl">Need care for a loved one?</h2>
            <p class="mt-2 text-[15px]">Call us or send a message and our team will help you build the right care plan.</p>
        </div>
        <div class="flex flex-wrap gap-4">
            <a href="tel:{{ config('site.phone_href') }}" class="btn-gold">
                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
                {{ config('site.phone') }}
            </a>
            <a href="{{ route('contact') }}" @click.prevent="$dispatch('open-contact')" class="inline-flex items-center rounded-[10px] px-7 py-3 text-sm font-semibold text-white ring-1 ring-gold/60 transition hover:bg-gold hover:text-black">Contact Us</a>
        </div>
    </div>
</section>
