<div>

    {{-- Hero slider --}}
    <section x-data="slider(6000)" @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false"
        aria-roledescription="carousel" aria-label="Highlights" class="relative isolate h-[78vh] min-h-[480px] max-h-[760px] overflow-hidden">
        @foreach (config('site.slides') as $i => $slide)
            <div data-slide wire:key="slide-{{ $i }}" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count(config('site.slides')) }}"
                :class="isActive({{ $i }}) && 'is-active'" :style="{ opacity: isActive({{ $i }}) ? 1 : 0 }"
                :aria-hidden="! isActive({{ $i }})" x-bind:inert="! isActive({{ $i }})"
                class="absolute inset-0" @if ($i !== 0) style="opacity: 0" aria-hidden="true" inert @endif>
                <img src="{{ asset($slide['image']) }}" alt="" class="absolute inset-0 -z-20 size-full object-cover"
                    @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/90 via-black/60 to-black/10"></div>

                <div class="container-site flex h-full items-center">
                    <div class="max-w-2xl">
                        <p class="text-gold-gradient mb-4 text-lg font-bold tracking-[0.25em] uppercase">Home Care</p>
                        @if ($i === 0)
                            <h1 class="text-4xl leading-tight sm:text-6xl">{{ $slide['title'] }}</h1>
                        @else
                            <p class="text-4xl leading-tight font-bold text-white sm:text-6xl">{{ $slide['title'] }}</p>
                        @endif
                        <div class="mt-9 flex flex-wrap gap-4">
                            <a href="{{ route('contact') }}" @click.prevent="$dispatch('open-contact')" class="btn-gold">Get in Touch</a>
                            <a wire:navigate href="{{ route('services.index') }}" class="inline-flex items-center rounded-[10px] px-7 py-3 text-sm font-semibold text-white ring-1 ring-white/40 transition hover:bg-white hover:text-black">Our Services</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <button type="button" @click="go(current - 1)" aria-label="Previous slide"
            class="absolute top-1/2 left-3 hidden size-11 -translate-y-1/2 place-items-center rounded-full bg-black/50 text-white ring-1 ring-white/20 transition hover:bg-gold md:grid">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button type="button" @click="go(current + 1)" aria-label="Next slide"
            class="absolute top-1/2 right-3 hidden size-11 -translate-y-1/2 place-items-center rounded-full bg-black/50 text-white ring-1 ring-white/20 transition hover:bg-gold md:grid">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </button>

        <div class="absolute inset-x-0 bottom-8 flex justify-center gap-3">
            @foreach (config('site.slides') as $i => $slide)
                <button type="button" wire:key="slide-dot-{{ $i }}" @click="go({{ $i }})" :aria-current="isActive({{ $i }})" aria-label="Go to slide {{ $i + 1 }}"
                    class="h-2.5 w-2.5 rounded-full bg-white/40 transition-all aria-[current=true]:w-8 aria-[current=true]:bg-gold"></button>
            @endforeach
        </div>
    </section>

    {{-- Services carousel --}}
    <section class="section">
        <div class="container-site">
            <x-section-heading eyebrow="What We Do" title="Our Services">
                We offer a comprehensive range of services, from personal care and medication management to companionship and light
                housekeeping. Our dedicated team ensures your loved ones receive the support they need to live comfortably, safely,
                and with dignity at home.
            </x-section-heading>

            <div x-data="carousel(3500)" @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false" class="relative mt-14">
                <div x-ref="track" @touchstart.passive="paused = true" @touchend.passive="touchEnd()" class="no-scrollbar -mx-4 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-px-4 px-4 pb-4 sm:mx-0 sm:scroll-px-0 sm:px-0">
                    @foreach (config('site.services') as $slug => $service)
                        <x-service-card wire:key="svc-{{ $slug }}" :slug="$slug" :service="$service" class="w-[82%] shrink-0 snap-start sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)]" />
                    @endforeach
                </div>

                <div class="mt-8 flex items-center justify-center gap-3">
                    <button type="button" @click="prev()" aria-label="Previous services"
                        class="grid size-11 place-items-center rounded-full bg-panel text-white ring-1 ring-line transition hover:bg-gold hover:text-black">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <a wire:navigate href="{{ route('services.index') }}" class="px-4 text-sm font-semibold text-gold hover:underline">View all services</a>
                    <button type="button" @click="next()" aria-label="Next services"
                        class="grid size-11 place-items-center rounded-full bg-panel text-white ring-1 ring-line transition hover:bg-gold hover:text-black">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <x-sections.why-choose-us />

    <x-sections.about-intro />

    {{-- Mission & Vision --}}
    <section class="section pt-0">
        <div class="container-site grid gap-6 md:grid-cols-2">
            <div class="rounded-xl border border-line bg-panel p-8 sm:p-10">
                <h2 class="text-3xl">Our <span class="text-gold">Mission</span></h2>
                <span class="mt-4 block h-1 w-16 rounded-full bg-gold-gradient"></span>
                <p class="mt-6 text-[15px] leading-8">
                    At Angels Home Care, our mission is to provide compassionate, personalized in-home care that enhances the quality of
                    life for seniors and individuals with special needs. We are dedicated to offering professional, respectful support
                    that promotes independence, comfort, and dignity for our clients.
                </p>
            </div>
            <div class="rounded-xl border border-line bg-panel p-8 sm:p-10">
                <h2 class="text-3xl">Our <span class="text-gold">Vision</span></h2>
                <span class="mt-4 block h-1 w-16 rounded-full bg-gold-gradient"></span>
                <p class="mt-6 text-[15px] leading-8">
                    Our vision is to be the trusted leader in home care services, recognized for our commitment to exceptional care and
                    meaningful relationships. We aim to empower individuals to live comfortably at home, fostering a community where
                    seniors and those in need receive the highest level of care and support.
                </p>
            </div>
        </div>
    </section>

    {{-- What makes us different --}}
    <section class="relative isolate overflow-hidden">
        <img src="{{ asset('images/bg-different.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover" loading="lazy">
        <div class="absolute inset-0 -z-10 bg-black/85"></div>

        <div class="container-site section grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
            <div>
                <x-section-heading align="left" eyebrow="Our Difference" title="What makes us different?" />
                <a href="{{ route('contact') }}" @click.prevent="$dispatch('open-contact')" class="btn-gold mt-8">Get in Touch</a>
            </div>

            <ul class="space-y-4">
                @foreach (config('site.differences') as $i => $item)
                    <li wire:key="diff-{{ $i }}" class="flex gap-4 rounded-xl border border-white/10 bg-black/60 p-5 backdrop-blur">
                        <span class="bg-gold-gradient grid size-9 shrink-0 place-items-center rounded-full text-white">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
                        </span>
                        <p class="text-[15px] leading-7"><strong class="text-white">{{ $item['title'] }}:</strong> {{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="section bg-panel">
        <div class="container-site">
            <div x-data="testimonials(7000)" @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false"
                aria-roledescription="carousel" aria-label="Client testimonials"
                class="rounded-xl bg-ink px-6 py-12 sm:px-16 sm:py-16">
                <h2 class="text-center text-3xl sm:text-4xl">Client’s Testimonials</h2>
                <span class="mx-auto mt-5 block h-1 w-16 rounded-full bg-gold-gradient"></span>

                <div class="relative mx-auto mt-10 max-w-3xl">
                    <div class="overflow-hidden transition-[height] duration-500 ease-out" :style="{ height }"
                        @touchstart.passive="touchStart($event)" @touchend.passive="touchEnd($event)">
                        <div x-ref="track" class="flex items-start transition-transform duration-700 ease-out" :style="{ transform: `translateX(-${current * 100}%)` }">
                            @foreach (config('site.testimonials') as $i => $review)
                                <figure wire:key="review-{{ $i }}" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count(config('site.testimonials')) }}"
                                    :aria-hidden="! isActive({{ $i }})" x-bind:inert="! isActive({{ $i }})" @if ($i !== 0) aria-hidden="true" inert @endif
                                    class="w-full shrink-0 px-1 text-center sm:px-4">
                                    <svg class="mx-auto size-10 text-gold/40" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.5 6C6.5 7.2 4 10 4 14v4h6v-6H7c0-2.3 1.3-4 3.5-5zm10 0C16.5 7.2 14 10 14 14v4h6v-6h-3c0-2.3 1.3-4 3.5-5z"/></svg>
                                    <blockquote class="mt-5 text-[15px] leading-8 text-neutral-200 italic sm:text-base">{{ $review['text'] }}</blockquote>
                                    <div class="mt-6 flex justify-center gap-1 text-gold" role="img" aria-label="5 out of 5 stars">
                                        @for ($s = 0; $s < 5; $s++)
                                            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2 3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21l1.4-7L2 9.3l7-.8z"/></svg>
                                        @endfor
                                    </div>
                                    <figcaption class="mt-4">
                                        <span class="block text-lg font-bold text-white">{{ $review['name'] }}</span>
                                        <span class="mt-0.5 block text-sm text-neutral-400">Client</span>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex items-center justify-center gap-5">
                    <button type="button" @click="go(current - 1)" aria-label="Previous testimonial"
                        class="grid size-10 place-items-center rounded-full bg-panel text-white ring-1 ring-line transition hover:bg-gold hover:text-black">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </button>

                    <div class="flex gap-3">
                        @foreach (config('site.testimonials') as $i => $review)
                            <button type="button" wire:key="review-dot-{{ $i }}" @click="go({{ $i }})" :aria-current="isActive({{ $i }})" @if ($i === 0) aria-current="true" @endif
                                aria-label="Show testimonial {{ $i + 1 }}"
                                class="h-2.5 w-2.5 rounded-full bg-white/30 transition-all aria-[current=true]:w-8 aria-[current=true]:bg-gold"></button>
                        @endforeach
                    </div>

                    <button type="button" @click="go(current + 1)" aria-label="Next testimonial"
                        class="grid size-10 place-items-center rounded-full bg-panel text-white ring-1 ring-line transition hover:bg-gold hover:text-black">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Blogs --}}
    <section class="section">
        <div class="container-site">
            <x-section-heading eyebrow="Our Blogs" title="Explore Our Blogs" />

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach (config('site.blogs') as $slug => $blog)
                    <x-blog-card wire:key="blog-{{ $slug }}" :slug="$slug" :blog="$blog" />
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.cta />
</div>
