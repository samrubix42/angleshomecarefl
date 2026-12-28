<div>
    <a href="{{ route('admin.enquiries.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        All enquiries
    </a>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">{{ $enquiry->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">
                Received {{ $enquiry->created_at->format('l, F j, Y \a\t g:i A') }}
                <span class="text-slate-400">({{ $enquiry->created_at->diffForHumans() }})</span>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: Your enquiry with '.config('site.short_name')) }}" class="adm-btn-primary">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/></svg>
                Reply by email
            </a>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $enquiry->phone) }}" class="adm-btn-secondary">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
                Call
            </a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="adm-card self-start p-6 lg:col-span-2">
            <h2 class="text-xs font-medium tracking-wide text-slate-500 uppercase">Message</h2>
            <p class="mt-3 text-[15px] leading-7 whitespace-pre-line text-slate-800">{{ $enquiry->message }}</p>
        </section>

        <div class="space-y-6">
            <section class="adm-card p-6">
                <h2 class="text-xs font-medium tracking-wide text-slate-500 uppercase">Contact details</h2>
                <dl class="mt-4 space-y-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Email</dt>
                        <dd class="mt-0.5 break-all"><a href="mailto:{{ $enquiry->email }}" class="font-medium text-slate-900 hover:text-brand">{{ $enquiry->email }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Phone</dt>
                        <dd class="mt-0.5"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $enquiry->phone) }}" class="font-medium text-slate-900 hover:text-brand">{{ $enquiry->phone }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Service</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $enquiry->service_title }}</dd>
                    </div>
                </dl>
            </section>

            <section class="adm-card p-6">
                <label for="status" class="text-xs font-medium tracking-wide text-slate-500 uppercase">Status</label>
                <select id="status" wire:model.live="status" class="adm-input mt-3">
                    @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                        <option wire:key="status-{{ $key }}" value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="adm-error">{{ $message }}</p> @enderror

                <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
                    <button type="button" wire:click="markUnread" class="adm-btn-secondary">Mark as unread</button>
                    <button type="button" @click="$dispatch('confirm', {
                        title: 'Delete enquiry?',
                        message: @js("The enquiry from {$enquiry->name} will be permanently deleted. This cannot be undone."),
                        confirmText: 'Delete enquiry',
                        action: () => $wire.delete(),
                    })" class="adm-btn-danger">Delete</button>
                </div>
            </section>
        </div>
    </div>
</div>
