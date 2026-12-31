<div>
    <x-page-banner title="Careers" image="images/about.jpg" />

    <section class="section">
        <div class="container-site">
            <x-section-heading eyebrow="Join Our Team" title="Make a difference, one home at a time">
                We are always looking for compassionate, reliable people who want to help seniors live safely and comfortably at home.
                Explore our open positions below and apply in a couple of minutes.
            </x-section-heading>

            @php
                $perks = [
                    ['title' => 'Flexible schedules', 'text' => 'Part-time, full-time and weekend shifts that fit your life.'],
                    ['title' => 'Meaningful work', 'text' => 'Build real relationships with the clients and families you support.'],
                    ['title' => 'Supportive team', 'text' => 'Friendly office staff and guidance whenever you need it.'],
                ];
            @endphp
            <ul class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ($perks as $perk)
                    <li wire:key="perk-{{ $loop->index }}" class="flex gap-4 rounded-xl border border-line bg-panel p-6">
                        <span class="bg-gold-gradient grid size-9 shrink-0 place-items-center rounded-full text-white">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
                        </span>
                        <div>
                            <h3 class="text-base">{{ $perk['title'] }}</h3>
                            <p class="mt-1 text-sm leading-6">{{ $perk['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section border-t border-white/5 bg-panel">
        <div class="container-site">
            <x-section-heading eyebrow="Open Positions" title="Current openings" />

            @if ($jobs->isEmpty())
                <div class="mx-auto mt-12 max-w-2xl rounded-xl border border-line bg-ink p-6 sm:p-10">
                    <div class="text-center">
                        <h3 class="text-xl">No open positions right now</h3>
                        <p class="mt-3 text-[15px] leading-7">
                            We don’t have any openings at the moment, but we’re always happy to hear from great caregivers.
                            Send us your details and resume below and we’ll reach out when a position opens up, or call us on
                            <a href="tel:{{ config('site.phone_href') }}" class="font-semibold text-gold hover:underline">{{ config('site.phone') }}</a>.
                        </p>
                    </div>
                    <div class="mt-8">
                        <livewire:job-application-form />
                    </div>
                </div>
            @else
                <div class="mx-auto mt-12 grid max-w-5xl gap-5">
                    @foreach ($jobs as $job)
                        <article wire:key="job-{{ $job->id }}" class="group relative rounded-xl border border-line bg-ink p-6 transition hover:border-gold/60 sm:p-8">
                            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                                <div class="min-w-0">
                                    <h3 class="text-xl sm:text-2xl">
                                        <a wire:navigate href="{{ route('careers.show', $job->slug) }}" class="after:absolute after:inset-0 group-hover:text-gold">{{ $job->title }}</a>
                                    </h3>
                                    <x-job-meta :job="$job" class="mt-3" />
                                    <p class="mt-4 text-sm leading-7">{{ $job->excerpt() }}</p>
                                </div>
                                <span class="btn-gold shrink-0 self-start md:self-center">View &amp; Apply</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-sections.cta />
</div>
