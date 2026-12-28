<div>
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Applications</h1>
        <p class="mt-1 text-sm text-slate-500">Job applications sent from the Careers page.</p>
    </div>

    <div class="adm-card mt-6">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4">
            <nav class="flex flex-wrap gap-1" aria-label="Filter by status">
                @foreach (['' => 'All'] + \App\Models\JobApplication::STATUSES as $key => $label)
                    <button type="button" wire:key="tab-{{ $key ?: 'all' }}" wire:click="setStatus('{{ $key }}')"
                        @class([
                            'flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-medium whitespace-nowrap transition',
                            'bg-slate-900 text-white' => $status === $key,
                            'text-slate-600 hover:bg-slate-100' => $status !== $key,
                        ])>
                        {{ $label }}
                        <span @class(['rounded-full px-1.5 text-xs tabular-nums', 'bg-white/20' => $status === $key, 'bg-slate-100 text-slate-500' => $status !== $key])>{{ $this->counts[$key] }}</span>
                    </button>
                @endforeach
            </nav>

            <div class="flex flex-col gap-2 sm:flex-row">
                <select wire:model.live="job" aria-label="Filter by job" class="adm-input sm:w-64">
                    <option value="">All jobs</option>
                    @foreach ($this->jobOptions as $id => $title)
                        <option wire:key="job-opt-{{ $id }}" value="{{ $id }}">{{ $title }}</option>
                    @endforeach
                </select>
                <div class="relative sm:flex-1 lg:max-w-sm">
                    <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search name, phone, email…" aria-label="Search applications" class="adm-input pl-9">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto" wire:loading.class="opacity-60" wire:target="search,job,setStatus,nextPage,previousPage">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs font-medium tracking-wide text-slate-500 uppercase">
                        <th scope="col" class="py-3 pr-3 pl-5">Applicant</th>
                        <th scope="col" class="hidden px-3 py-3 md:table-cell">Phone</th>
                        <th scope="col" class="hidden px-3 py-3 lg:table-cell">Applied for</th>
                        <th scope="col" class="px-3 py-3">Resume</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="py-3 pl-3 pr-2 text-right">Applied</th>
                        <th scope="col" class="py-3 pr-4 pl-1"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->applications as $application)
                        <tr wire:key="application-{{ $application->id }}" class="relative transition hover:bg-slate-50">
                            <td class="py-3 pr-3 pl-5">
                                <a href="{{ route('admin.applications.show', $application) }}" wire:navigate class="flex items-center gap-3 after:absolute after:inset-0">
                                    <span @class(['size-2 shrink-0 rounded-full', 'bg-brand-500' => $application->isUnread(), 'bg-transparent' => ! $application->isUnread()])>
                                        <span class="sr-only">{{ $application->isUnread() ? 'Unread' : '' }}</span>
                                    </span>
                                    <span class="min-w-0">
                                        <span @class(['block truncate', 'font-semibold text-slate-900' => $application->isUnread(), 'font-medium text-slate-700' => ! $application->isUnread()])>{{ $application->name }}</span>
                                        <span class="block truncate text-xs text-slate-500">{{ $application->email ?? 'No email' }}</span>
                                    </span>
                                </a>
                            </td>
                            <td class="hidden px-3 py-3 whitespace-nowrap text-slate-600 md:table-cell">{{ $application->phone }}</td>
                            <td class="hidden max-w-56 truncate px-3 py-3 text-slate-600 lg:table-cell">{{ $application->job_title }}</td>
                            <td class="px-3 py-3">
                                @if ($application->resume_path)
                                    <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-600">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8z"/><path d="M14 3v5h5"/></svg>
                                        Attached
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-3 py-3"><x-admin-status :status="$application->status" :label="$application->statusLabel()" /></td>
                            <td class="py-3 pr-2 pl-3 text-right whitespace-nowrap text-slate-500">
                                <time datetime="{{ $application->created_at->toIso8601String() }}" title="{{ $application->created_at->format('M j, Y g:i A') }}">
                                    {{ $application->created_at->isToday() ? $application->created_at->format('g:i A') : $application->created_at->format('M j, Y') }}
                                </time>
                            </td>
                            <td class="py-3 pr-4 pl-1 text-right">
                                <button type="button" @click="$dispatch('confirm', {
                                        title: 'Delete application?',
                                        message: @js("{$application->name}’s application and resume will be permanently deleted. This cannot be undone."),
                                        confirmText: 'Delete application',
                                        action: () => $wire.delete({{ $application->id }}),
                                    })"
                                    class="relative z-10 rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete {{ $application->name }}">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">No applications found</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    @if ($search !== '' || $status !== '' || $job !== '')
                                        Try a different search or filter.
                                    @else
                                        Applications from the Careers page will appear here.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->applications->hasPages())
            <div class="flex items-center justify-between gap-4 border-t border-slate-200 px-5 py-3 text-sm">
                <p class="text-slate-500">
                    Showing <span class="font-medium text-slate-700">{{ $this->applications->firstItem() }}–{{ $this->applications->lastItem() }}</span>
                    of <span class="font-medium text-slate-700">{{ $this->applications->total() }}</span>
                </p>
                <div class="flex gap-2">
                    <button type="button" wire:click="previousPage" @disabled($this->applications->onFirstPage()) class="adm-btn-secondary disabled:pointer-events-none">Previous</button>
                    <button type="button" wire:click="nextPage" @disabled(! $this->applications->hasMorePages()) class="adm-btn-secondary disabled:pointer-events-none">Next</button>
                </div>
            </div>
        @endif
    </div>
</div>
