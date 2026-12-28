{{-- Site-wide contact modal. Open it from anywhere with: @click="$dispatch('open-contact')" --}}
<dialog x-data="contactModal" @open-contact.window="open()" @click.self="close()" @close="closed()"
    aria-labelledby="contact-modal-title"
    class="m-auto w-[calc(100%-2rem)] max-w-2xl overflow-visible bg-transparent p-0 text-muted backdrop:bg-black/75 backdrop:backdrop-blur-sm">
    <div class="relative max-h-[calc(100dvh-2rem)] overflow-y-auto rounded-2xl border border-line bg-panel shadow-2xl shadow-black">
        <span class="bg-gold-gradient block h-1 w-full rounded-t-2xl"></span>

        <button type="button" @click="close()" aria-label="Close"
            class="absolute top-4 right-4 grid size-9 place-items-center rounded-full text-neutral-400 transition hover:bg-white/10 hover:text-white">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>

        <div class="p-6 sm:p-9">
            <p class="mb-2 text-xs font-bold tracking-[0.2em] text-gold uppercase">Get in touch</p>
            <h2 id="contact-modal-title" class="pr-10 text-2xl sm:text-3xl">How can we help your family?</h2>
            <p class="mt-3 mb-7 text-[15px]">
                Send us a few details and our care team will reach out shortly, or call
                <a href="tel:{{ config('site.phone_href') }}" class="font-semibold whitespace-nowrap text-gold hover:underline">{{ config('site.phone') }}</a>.
            </p>

            <livewire:contact-form id-prefix="modal" />
        </div>
    </div>
</dialog>
