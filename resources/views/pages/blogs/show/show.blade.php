<div>
    <x-page-banner :title="$blog->title" :crumbs="['Blog' => route('blogs.index')]" :image="$blog->imageUrl()" />

    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-[1fr_340px]">
            <article>
                <img src="{{ $blog->imageUrl() }}" alt="" class="aspect-[16/9] w-full rounded-xl object-cover" width="900" height="506">

                <p class="mt-8 flex items-center gap-2 text-sm text-gold">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                    <time datetime="{{ $blog->date()->toDateString() }}">{{ $blog->date()->format('F j, Y') }}</time>
                    @if ($category = $blog->visibleCategory())
                        <span aria-hidden="true">·</span>
                        <a wire:navigate href="{{ route('blogs.index', ['category' => $category->slug]) }}" class="font-semibold hover:underline">{{ $category->title }}</a>
                    @endif
                </p>
                <h2 class="mt-3 text-3xl leading-tight sm:text-4xl">{{ $blog->title }}</h2>
                <span class="mt-5 mb-8 block h-1 w-20 rounded-full bg-gold-gradient"></span>

                <div class="prose-site text-[15px]">
                    {!! $blog->content !!}
                </div>
            </article>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                @if ($others->isNotEmpty())
                <div class="rounded-xl border border-line bg-panel p-6">
                    <h2 class="text-xl">Latest Blogs</h2>
                    <span class="mt-3 mb-5 block h-0.5 w-12 bg-gold-gradient"></span>
                    <ul class="space-y-5">
                        @foreach ($others as $other)
                            <li wire:key="other-{{ $other->id }}">
                                <a wire:navigate href="{{ route('blogs.show', $other->slug) }}" class="group flex gap-4">
                                    <img src="{{ $other->imageUrl() }}" alt="" class="size-20 shrink-0 rounded-lg object-cover" loading="lazy" width="80" height="80">
                                    <span>
                                        <span class="block text-sm leading-snug font-semibold text-white group-hover:text-gold">{{ $other->title }}</span>
                                        <span class="mt-1 block text-xs text-neutral-500">{{ $other->date()->format('F j, Y') }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="rounded-xl border border-gold/40 bg-ink p-6 text-center">
                    <h2 class="text-xl">Talk to our care team</h2>
                    <p class="mt-3 text-sm leading-7">Call us or fill out the form and we will contact you shortly.</p>
                    <a href="tel:{{ config('site.phone_href') }}" class="btn-gold mt-5 w-full">{{ config('site.phone') }}</a>
                    <a href="{{ route('contact') }}" @click.prevent="$dispatch('open-contact')" class="mt-3 block text-sm font-semibold text-gold hover:underline">Send a message</a>
                </div>
            </aside>
        </div>
    </section>
</div>
