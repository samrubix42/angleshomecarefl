<div>
    <a href="{{ route('admin.careers.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        All jobs
    </a>

    <h1 class="mt-4 text-2xl font-semibold text-slate-900">{{ $jobId ? 'Edit job' : 'New job' }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ $jobId ? 'Update this job opening.' : 'Post a new opening on the Careers page.' }}</p>

    <form wire:submit="save" class="mt-6 grid gap-6 lg:grid-cols-3" novalidate>
        <div class="space-y-6 lg:col-span-2">
            <section class="adm-card space-y-5 p-6">
                <div>
                    <label for="title" class="adm-label">Job title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" wire:model="title" placeholder="e.g. Home Health Aide" class="adm-input" @error('title') aria-invalid="true" @enderror>
                    @error('title') <p class="adm-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <span class="adm-label">Job description (JD) <span class="text-red-500">*</span></span>
                    <div wire:ignore x-data="richEditor('description', @js(asset('tinymce')))" class="overflow-hidden rounded-lg border border-slate-300">
                        <textarea x-ref="textarea" class="block h-[460px] w-full p-3 text-sm" aria-label="Job description"></textarea>
                        <p x-show="failed" x-cloak class="border-t border-slate-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">The rich text editor could not load. Refresh the page to try again.</p>
                    </div>
                    @error('description') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="adm-card p-6">
                <h2 class="text-sm font-semibold text-slate-900">Visibility</h2>
                <label class="mt-4 flex cursor-pointer items-start gap-3">
                    <span class="relative mt-0.5 inline-flex h-5 w-9 shrink-0">
                        <input type="checkbox" wire:model="is_active" class="peer sr-only">
                        <span class="absolute inset-0 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500 peer-focus-visible:ring-3 peer-focus-visible:ring-emerald-500/30"></span>
                        <span class="absolute top-0.5 left-0.5 size-4 rounded-full bg-white shadow-sm transition-all peer-checked:left-[18px]"></span>
                    </span>
                    <span class="text-sm">
                        <span class="block font-medium text-slate-900">Active</span>
                        <span class="block text-slate-500">Inactive jobs are hidden from the website and stop accepting applications.</span>
                    </span>
                </label>
            </section>

            <section class="adm-card space-y-5 p-6">
                <h2 class="text-sm font-semibold text-slate-900">Details</h2>
                <div>
                    <label for="experience" class="adm-label">Experience</label>
                    <input type="text" id="experience" wire:model="experience" placeholder="e.g. 1+ years, Fresher" class="adm-input" @error('experience') aria-invalid="true" @enderror>
                    @error('experience') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="location" class="adm-label">Location</label>
                    <input type="text" id="location" wire:model="location" placeholder="e.g. Mount Dora, FL" class="adm-input" @error('location') aria-invalid="true" @enderror>
                    @error('location') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="working_hours" class="adm-label">Working hours</label>
                    <input type="text" id="working_hours" wire:model="working_hours" placeholder="e.g. Mon-Fri, 8:00 AM - 4:30 PM" class="adm-input" @error('working_hours') aria-invalid="true" @enderror>
                    @error('working_hours') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="slug" class="adm-label">URL <span class="font-normal text-slate-400">(optional)</span></label>
                    <div class="flex rounded-lg shadow-xs">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 px-2.5 text-xs text-slate-500">/careers/</span>
                        <input type="text" id="slug" wire:model="slug" placeholder="auto from title" class="adm-input rounded-l-none shadow-none" @error('slug') aria-invalid="true" @enderror>
                    </div>
                    @error('slug') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
            </section>

            <div class="flex gap-2">
                <button type="submit" class="adm-btn-primary flex-1" wire:loading.attr="disabled" wire:target="save">
                    <svg wire:loading wire:target="save" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    {{ $jobId ? 'Save changes' : 'Publish job' }}
                </button>
                <a href="{{ route('admin.careers.index') }}" wire:navigate class="adm-btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
