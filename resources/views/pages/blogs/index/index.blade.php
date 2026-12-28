<div>
    <x-page-banner title="Blog" />

    <section class="section">
        <div class="container-site">
            <x-section-heading eyebrow="Our Blogs" title="Explore Our Blogs" />

            @if ($categories->isNotEmpty())
                <nav class="mt-10 flex flex-wrap justify-center gap-2" aria-label="Blog categories">
                    @foreach (['' => 'All'] + $categories->pluck('title', 'slug')->all() as $slug => $label)
                        <button type="button" wire:key="cat-{{ $slug ?: 'all' }}" wire:click="$set('category', @js($slug))"
                            @if (($current?->slug ?? '') === $slug) aria-current="true" @endif
                            @class([
                                'rounded-full border px-4 py-1.5 text-sm font-semibold transition',
                                'border-gold bg-gold-gradient text-white' => ($current?->slug ?? '') === $slug,
                                'border-line text-neutral-300 hover:border-gold hover:text-gold' => ($current?->slug ?? '') !== $slug,
                            ])>{{ $label }}</button>
                    @endforeach
                </nav>
            @endif

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($blogs as $blog)
                    <x-blog-card wire:key="blog-{{ $blog->id }}" :blog="$blog" />
                @empty
                    <p class="text-center md:col-span-2 lg:col-span-3">New articles are coming soon.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
