<div>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Enquiries</h1>
            <p class="mt-1 text-sm text-slate-500">Messages sent through the website contact form.</p>
        </div>
        <button type="button" wire:click="export" class="adm-btn-secondary">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg>
            Export CSV
        </button>
    </div>

    <div class="adm-card mt-6">
        {{-- Toolbar --}}
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 md:flex-row md:items-center md:justify-between">
            <nav class="-mb-px flex gap-1 overflow-x-auto" aria-label="Filter by status">
                @foreach (['' => 'All'] + \App\Models\Enquiry::STATUSES as $key => $label)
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

            <div class="relative md:w-72">
                <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search name, email, phone…" aria-label="Search enquiries" class="adm-input pl-9">
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto" wire:loading.class="opacity-60" wire:target="search,setStatus,nextPage,previousPage,gotoPage">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs font-medium tracking-wide text-slate-500 uppercase">
                        <th scope="col" class="py-3 pr-3 pl-5">Contact</th>
                        <th scope="col" class="hidden px-3 py-3 md:table-cell">Phone</th>
                        <th scope="col" class="hidden px-3 py-3 lg:table-cell">Service</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="py-3 pl-3 pr-2 text-right">Received</th>
                        <th scope="col" class="py-3 pr-4 pl-1"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->enquiries as $enquiry)
                        <tr wire:key="enquiry-{{ $enquiry->id }}" class="group relative transition hover:bg-slate-50">
                            <td class="py-3 pr-3 pl-5">
                                <a href="{{ route('admin.enquiries.show', $enquiry) }}" wire:navigate class="flex items-center gap-3 after:absolute after:inset-0">
                                    <span @class(['size-2 shrink-0 rounded-full', 'bg-brand-500' => $enquiry->isUnread(), 'bg-transparent' => ! $enquiry->isUnread()])>
                                        <span class="sr-only">{{ $enquiry->isUnread() ? 'Unread' : '' }}</span>
                                    </span>
                                    <span class="min-w-0">
                                        <span @class(['block truncate', 'font-semibold text-slate-900' => $enquiry->isUnread(), 'font-medium text-slate-700' => ! $enquiry->isUnread()])>{{ $enquiry->name }}</span>
                                        <span class="block truncate text-xs text-slate-500">{{ $enquiry->email }}</span>
                                    </span>
                                </a>
                            </td>
                            <td class="hidden px-3 py-3 whitespace-nowrap text-slate-600 md:table-cell">{{ $enquiry->phone }}</td>
                            <td class="hidden max-w-56 truncate px-3 py-3 text-slate-600 lg:table-cell">{{ $enquiry->service_title }}</td>
                            <td class="px-3 py-3"><x-admin-status :status="$enquiry->status" /></td>
                            <td class="py-3 pr-2 pl-3 text-right whitespace-nowrap text-slate-500">
                                <time datetime="{{ $enquiry->created_at->toIso8601String() }}" title="{{ $enquiry->created_at->format('M j, Y g:i A') }}">
                                    {{ $enquiry->created_at->isToday() ? $enquiry->created_at->format('g:i A') : $enquiry->created_at->format('M j, Y') }}
                                </time>
                            </td>
                            <td class="py-3 pr-4 pl-1 text-right">
                                <button type="button" @click="$dispatch('confirm', {
                                        title: 'Delete enquiry?',
                                        message: @js("The enquiry from {$enquiry->name} will be permanently deleted. This cannot be undone."),
                                        confirmText: 'Delete enquiry',
                                        action: () => $wire.delete({{ $enquiry->id }}),
                                    })"
                                    class="relative z-10 rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete {{ $enquiry->name }}">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">No enquiries found</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    @if ($search !== '' || $status !== '')
                                        Try a different search or filter.
                                    @else
                                        Messages from the website contact form will appear here.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($this->enquiries->hasPages())
            <div class="flex items-center justify-between gap-4 border-t border-slate-200 px-5 py-3 text-sm">
                <p class="text-slate-500">
                    Showing <span class="font-medium text-slate-700">{{ $this->enquiries->firstItem() }}–{{ $this->enquiries->lastItem() }}</span>
                    of <span class="font-medium text-slate-700">{{ $this->enquiries->total() }}</span>
                </p>
                <div class="flex gap-2">
                    <button type="button" wire:click="previousPage" @disabled($this->enquiries->onFirstPage()) class="adm-btn-secondary disabled:pointer-events-none">Previous</button>
                    <button type="button" wire:click="nextPage" @disabled(! $this->enquiries->hasMorePages()) class="adm-btn-secondary disabled:pointer-events-none">Next</button>
                </div>
            </div>
        @endif
    </div>
</div>
