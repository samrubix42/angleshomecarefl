<div>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Careers</h1>
            <p class="mt-1 text-sm text-slate-500">Job openings shown on the website’s Careers page.</p>
        </div>
        <a href="{{ route('admin.careers.create') }}" wire:navigate class="adm-btn-primary">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            New job
        </a>
    </div>

    <div class="adm-card mt-6">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 md:flex-row md:items-center md:justify-between">
            <nav class="flex flex-wrap gap-1" aria-label="Filter jobs">
                @foreach (['' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $key => $label)
                    <button type="button" wire:key="filter-{{ $key ?: 'all' }}" wire:click="setFilter('{{ $key }}')"
                        @class([
                            'flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-medium transition',
                            'bg-slate-900 text-white' => $filter === $key,
                            'text-slate-600 hover:bg-slate-100' => $filter !== $key,
                        ])>
                        {{ $label }}
                        <span @class(['rounded-full px-1.5 text-xs tabular-nums', 'bg-white/20' => $filter === $key, 'bg-slate-100 text-slate-500' => $filter !== $key])>{{ $this->counts[$key] }}</span>
                    </button>
                @endforeach
            </nav>

            <div class="relative md:w-72">
                <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search title or location…" aria-label="Search jobs" class="adm-input pl-9">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs font-medium tracking-wide text-slate-500 uppercase">
                        <th scope="col" class="py-3 pr-3 pl-5">Job</th>
                        <th scope="col" class="hidden px-3 py-3 md:table-cell">Experience</th>
                        <th scope="col" class="hidden px-3 py-3 lg:table-cell">Working hours</th>
                        <th scope="col" class="px-3 py-3 text-center">Applications</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="sticky right-0 bg-white py-3 pr-5 pl-3 text-right"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->jobs as $job)
                        <tr wire:key="job-{{ $job->id }}" class="group transition hover:bg-slate-50">
                            <td class="py-3 pr-3 pl-5">
                                <a href="{{ route('admin.careers.edit', $job) }}" wire:navigate class="font-medium text-slate-900 hover:text-brand">{{ $job->title }}</a>
                                <p class="text-xs text-slate-500">{{ $job->location ?: '—' }} · Posted {{ $job->created_at->format('M j, Y') }}</p>
                            </td>
                            <td class="hidden px-3 py-3 text-slate-600 md:table-cell">{{ $job->experience ?: '—' }}</td>
                            <td class="hidden max-w-52 truncate px-3 py-3 text-slate-600 lg:table-cell">{{ $job->working_hours ?: '—' }}</td>
                            <td class="px-3 py-3 text-center">
                                <a href="{{ route('admin.applications.index', ['job' => $job->id]) }}" wire:navigate class="inline-flex min-w-8 justify-center rounded-md bg-slate-100 px-2 py-0.5 font-medium text-slate-700 tabular-nums hover:bg-slate-200">{{ $job->applications_count }}</a>
                            </td>
                            <td class="px-3 py-3">
                                <button type="button" wire:click="toggleActive({{ $job->id }})" role="switch" aria-checked="{{ $job->is_active ? 'true' : 'false' }}" aria-label="Show “{{ $job->title }}” on the website"
                                    class="group inline-flex items-center gap-2">
                                    <span @class(['relative inline-flex h-5 w-9 shrink-0 rounded-full transition', 'bg-emerald-500' => $job->is_active, 'bg-slate-300' => ! $job->is_active])>
                                        <span @class(['absolute top-0.5 size-4 rounded-full bg-white shadow-sm transition-all', 'left-[18px]' => $job->is_active, 'left-0.5' => ! $job->is_active])></span>
                                    </span>
                                    <span @class(['text-xs font-medium', 'text-emerald-700' => $job->is_active, 'text-slate-500' => ! $job->is_active])>{{ $job->is_active ? 'Active' : 'Inactive' }}</span>
                                </button>
                            </td>
                            <td class="sticky right-0 bg-white py-3 pr-5 pl-3 transition group-hover:bg-slate-50">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($job->is_active)
                                        <a href="{{ route('careers.show', $job->slug) }}" target="_blank" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="View on website" aria-label="View “{{ $job->title }}” on website">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.careers.edit', $job) }}" wire:navigate class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="Edit" aria-label="Edit “{{ $job->title }}”">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/></svg>
                                    </a>
                                    <button type="button" @click="$dispatch('confirm', {
                                            title: 'Delete job?',
                                            message: @js("“{$job->title}” will be removed from the website. Its {$job->applications_count} application(s) are kept but will no longer be linked to this job."),
                                            confirmText: 'Delete job',
                                            action: () => $wire.delete({{ $job->id }}),
                                        })"
                                        class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete “{{ $job->title }}”">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">No jobs found</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    @if ($search !== '' || $filter !== '')
                                        Try a different search or filter.
                                    @else
                                        <a href="{{ route('admin.careers.create') }}" wire:navigate class="font-medium text-brand hover:underline">Post your first job opening</a>.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
