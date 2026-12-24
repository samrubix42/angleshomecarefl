<x-layouts.app title="Blog" description="Articles from Angels Home Care on in-home care, dementia support, recovery after surgery, and knowing when a loved one needs help.">
    <x-page-banner title="Blog" />

    <section class="section">
        <div class="container-site">
            <x-section-heading eyebrow="Our Blogs" title="Explore Our Blogs" />

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach (config('site.blogs') as $slug => $blog)
                    <x-blog-card :slug="$slug" :blog="$blog" />
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
