<div>
    <x-page-banner :title="$job->title" :crumbs="['Careers' => route('careers.index')]" image="images/about.jpg" />

    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-[1fr_340px]">
            <article class="min-w-0">
                <h2 class="text-3xl sm:text-4xl">{{ $job->title }}</h2>
                <span class="mt-5 block h-1 w-20 rounded-full bg-gold-gradient"></span>
                <x-job-meta :job="$job" class="mt-6" />

                <h3 class="mt-10 text-xl text-gold">Job Description</h3>
                <div class="prose-site mt-4 text-[15px]">
                    {!! $job->description !!}
                </div>

                <div id="apply" class="mt-12 scroll-mt-28 rounded-xl border border-line bg-panel p-6 sm:p-10">
                    <p class="mb-3 text-sm font-bold tracking-[0.2em] text-gold uppercase">Apply now</p>
                    <h2 class="text-2xl sm:text-3xl">Apply for {{ $job->title }}</h2>
                    <span class="mt-5 mb-8 block h-1 w-20 rounded-full bg-gold-gradient"></span>

                    <livewire:job-application-form :job-id="$job->id" />
                </div>
            </article>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-xl border border-line bg-panel p-6">
                    <h2 class="text-xl">Job Overview</h2>
                    <span class="mt-3 mb-5 block h-0.5 w-12 bg-gold-gradient"></span>
                    <dl class="divide-y divide-line text-sm">
                        @foreach (['Position' => $job->title, 'Experience' => $job->experience, 'Location' => $job->location, 'Working hours' => $job->working_hours, 'Posted' => $job->created_at->format('F j, Y')] as $label => $value)
                            @if (filled($value))
                                <div wire:key="overview-{{ $loop->index }}" class="flex justify-between gap-4 py-3">
                                    <dt>{{ $label }}</dt>
                                    <dd class="text-right text-white">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                    <a href="#apply" class="btn-gold mt-5 w-full">Apply Now</a>
                </div>

                <div class="rounded-xl border border-gold/40 bg-ink p-6 text-center">
                    <h2 class="text-xl">Questions about this role?</h2>
                    <p class="mt-3 text-sm leading-7">Call our office and we’ll be happy to help.</p>
                    <a href="tel:{{ config('site.phone_href') }}" class="btn-gold mt-5 w-full">{{ config('site.phone') }}</a>
                    <a wire:navigate href="{{ route('careers.index') }}" class="mt-3 block text-sm font-semibold text-gold hover:underline">See all openings</a>
                </div>
            </aside>
        </div>
    </section>
</div>
