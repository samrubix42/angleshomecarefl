<div>
    <x-page-banner title="Services" />

    <section class="section">
        <div class="container-site">
            <x-section-heading eyebrow="What We Do" title="Our Services">
                We offer a comprehensive range of services, from personal care and medication management to companionship and light
                housekeeping. Our dedicated team ensures your loved ones receive the support they need to live comfortably, safely,
                and with dignity at home.
            </x-section-heading>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (config('site.services') as $slug => $service)
                    <x-service-card wire:key="svc-{{ $slug }}" :slug="$slug" :service="$service" :list="true" />
                @endforeach
            </div>
        </div>
    </section>

    <x-sections.cta />
</div>
