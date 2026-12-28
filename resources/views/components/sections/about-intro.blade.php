@props(['full' => false])

<section class="section">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div class="relative pb-10 lg:pb-12">
            <img src="{{ asset('images/about.jpg') }}" alt="A caregiver smiling with a senior man seated in an armchair at home"
                class="aspect-[4/5] w-full rounded-xl object-cover sm:aspect-[5/4] lg:aspect-[4/5]" loading="lazy" width="600" height="750">
            <div class="absolute bottom-0 left-4 rounded-xl border border-gold/30 bg-panel/95 px-6 py-5 shadow-2xl backdrop-blur sm:left-8">
                <p class="text-lg font-bold text-gold sm:text-xl">Professional Care You Can Trust</p>
            </div>
        </div>

        <div>
            <p class="mb-3 text-sm font-bold tracking-[0.2em] text-gold uppercase">About Us</p>
            <h2 class="text-3xl leading-tight sm:text-4xl">
                Compassionate Care for <span class="text-gold">Your Loved Ones</span> in Mount Dora, Florida &amp; Around
            </h2>
            <span class="mt-5 block h-1 w-20 rounded-full bg-gold-gradient"></span>

            <div class="mt-6 space-y-5 text-[15px] leading-8">
                <p>
                    At Angels Home Care, we believe that everyone deserves to age with dignity, respect, and the highest quality of care.
                    Based in Mount Dora, Florida, we are a dedicated team committed to providing exceptional in-home care services for
                    seniors and individuals with specialized needs. We understand that every person’s situation is unique, and we work
                    closely with families to develop personalized care plans that ensure comfort, safety, and independence.
                </p>

                @if ($full)
                    <p>
                        Our caregivers are highly trained professionals who provide not only physical support but also emotional
                        companionship. We strive to create an environment where our clients feel cared for and valued, helping them
                        maintain their quality of life while staying in the comfort of their own home.
                    </p>
                    <p class="font-semibold text-white">
                        Angels Home Care is here to give your loved ones the care and attention they deserve. Let us take the worry out of caregiving.
                    </p>
                @endif
            </div>

            <div class="mt-8 flex flex-wrap gap-4">
                @if ($full)
                    <a href="{{ route('contact') }}" @click.prevent="$dispatch('open-contact')" class="btn-gold">Get in Touch</a>
                    <a href="tel:{{ config('site.phone_href') }}" class="inline-flex items-center gap-2 rounded-[10px] px-6 py-3 text-sm font-semibold text-white ring-1 ring-gold/60 transition hover:bg-gold hover:text-black">
                        Call {{ config('site.phone') }}
                    </a>
                @else
                    <a wire:navigate href="{{ route('about') }}" class="btn-gold">Read More</a>
                @endif
            </div>
        </div>
    </div>
</section>
