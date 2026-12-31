<div>
    <a href="{{ route('admin.applications.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        All applications
    </a>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">{{ $application->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">
                Applied for <span class="font-medium text-slate-700">{{ $application->job_title }}</span>
                on {{ $application->created_at->format('F j, Y \a\t g:i A') }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $application->phone) }}" class="adm-btn-primary">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
                Call
            </a>
            @if ($application->email)
                <a href="mailto:{{ $application->email }}?subject={{ rawurlencode('Your application for '.$application->job_title) }}" class="adm-btn-secondary">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    Email
                </a>
            @endif
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="adm-card p-6">
                <h2 class="text-xs font-medium tracking-wide text-slate-500 uppercase">Applicant details</h2>
                <dl class="mt-4 grid gap-5 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Name</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">{{ $application->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Phone</dt>
                        <dd class="mt-0.5"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $application->phone) }}" class="font-medium text-slate-900 hover:text-brand">{{ $application->phone }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Email</dt>
                        <dd class="mt-0.5 break-all">
                            @if ($application->email)
                                <a href="mailto:{{ $application->email }}" class="font-medium text-slate-900 hover:text-brand">{{ $application->email }}</a>
                            @else
                                <span class="text-slate-400">Not provided</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Applied for</dt>
                        <dd class="mt-0.5 font-medium text-slate-900">
                            @if ($application->jobOpening)
                                <a href="{{ route('admin.careers.edit', $application->jobOpening) }}" wire:navigate class="hover:text-brand">{{ $application->job_title }}</a>
                            @elseif ($application->job_title === \App\Models\JobApplication::GENERAL_TITLE)
                                {{ $application->job_title }}
                            @else
                                {{ $application->job_title }} <span class="font-normal text-slate-400">(job deleted)</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="adm-card p-6">
                <h2 class="text-xs font-medium tracking-wide text-slate-500 uppercase">Resume</h2>
                @if ($application->resume_path)
                    <div class="mt-4 flex items-center gap-4 rounded-lg border border-slate-200 p-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                        </span>
                        <p class="min-w-0 flex-1 truncate text-sm font-medium text-slate-900">{{ $application->resume_name ?? 'resume' }}</p>
                        <button type="button" wire:click="downloadResume" class="adm-btn-secondary">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg>
                            Download
                        </button>
                    </div>
                @else
                    <p class="mt-3 text-sm text-slate-500">No resume was uploaded with this application.</p>
                @endif
            </section>
        </div>

        <section class="adm-card self-start p-6">
            <label for="status" class="text-xs font-medium tracking-wide text-slate-500 uppercase">Status</label>
            <select id="status" wire:model.live="status" class="adm-input mt-3">
                @foreach (\App\Models\JobApplication::STATUSES as $key => $label)
                    <option wire:key="status-{{ $key }}" value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="adm-error">{{ $message }}</p> @enderror

            <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
                <button type="button" wire:click="markUnread" class="adm-btn-secondary">Mark as unread</button>
                <button type="button" @click="$dispatch('confirm', {
                        title: 'Delete application?',
                        message: @js("{$application->name}'s application and resume will be permanently deleted. This cannot be undone."),
                        confirmText: 'Delete application',
                        action: () => $wire.delete(),
                    })" class="adm-btn-danger">Delete</button>
            </div>
        </section>
    </div>
</div>
