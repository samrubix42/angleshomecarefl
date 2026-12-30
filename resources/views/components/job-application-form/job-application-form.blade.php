<div>
    @if ($sent)
        <div role="status" class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-6 text-center">
            <span class="mx-auto grid size-12 place-items-center rounded-full bg-emerald-500/20 text-emerald-300">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
            </span>
            <p class="mt-4 text-lg font-bold text-white">Thank you! Your application has been received.</p>
            <p class="mt-1 text-sm text-emerald-100/80">Our team will review it and get in touch with you soon.</p>
        </div>
    @else
        <form wire:submit="submit" novalidate class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            @error('form')
                <div role="alert" class="rounded-lg border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-200 sm:col-span-2">{{ $message }}</div>
            @enderror

            <div>
                <label for="apply-name" class="mb-2 block text-sm font-semibold text-white">Full Name <span class="text-gold">*</span></label>
                <input type="text" id="apply-name" wire:model="name" required autocomplete="name" class="form-input" @error('name') aria-invalid="true" aria-describedby="apply-name-error" @enderror>
                @error('name') <p id="apply-name-error" class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="apply-phone" class="mb-2 block text-sm font-semibold text-white">Phone Number <span class="text-gold">*</span></label>
                <input type="tel" id="apply-phone" wire:model="phone" required autocomplete="tel" class="form-input" @error('phone') aria-invalid="true" aria-describedby="apply-phone-error" @enderror>
                @error('phone') <p id="apply-phone-error" class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="apply-email" class="mb-2 block text-sm font-semibold text-white">Email <span class="font-normal text-neutral-500">(optional)</span></label>
                <input type="email" id="apply-email" wire:model="email" autocomplete="email" class="form-input" @error('email') aria-invalid="true" aria-describedby="apply-email-error" @enderror>
                @error('email') <p id="apply-email-error" class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <span class="mb-2 block text-sm font-semibold text-white">Resume <span class="font-normal text-neutral-500">(optional · PDF or Word, max 5 MB)</span></span>

                @if ($resume && ! $errors->has('resume'))
                    <div class="flex items-center gap-3 rounded-lg border border-line bg-card px-4 py-3">
                        <svg class="size-5 shrink-0 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                        <span class="min-w-0 flex-1 truncate text-sm text-white">{{ $resume->getClientOriginalName() }}</span>
                        <button type="button" wire:click="removeResume" class="text-sm font-semibold text-neutral-400 hover:text-red-400">Remove</button>
                    </div>
                @else
                    <label for="apply-resume"
                        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-line bg-card px-4 py-7 text-center transition hover:border-gold/60">
                        <svg wire:loading.remove wire:target="resume" class="size-7 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M5 20h14"/></svg>
                        <svg wire:loading wire:target="resume" class="size-7 animate-spin text-gold" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span class="text-sm text-white" wire:loading.remove wire:target="resume"><span class="font-semibold text-gold">Choose a file</span> to upload your resume</span>
                        <span class="text-sm text-white" wire:loading wire:target="resume">Uploading…</span>
                        <input type="file" id="apply-resume" wire:model="resume" accept=".pdf,.doc,.docx" class="sr-only" @error('resume') aria-invalid="true" aria-describedby="apply-resume-error" @enderror>
                    </label>
                @endif
                @error('resume') <p id="apply-resume-error" class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="submit,resume" class="btn-gold w-full disabled:cursor-wait disabled:opacity-70 sm:w-auto">
                    <svg wire:loading wire:target="submit" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span wire:loading.remove wire:target="submit">Submit Application</span>
                    <span wire:loading wire:target="submit">Submitting…</span>
                </button>
            </div>
        </form>
    @endif
</div>
