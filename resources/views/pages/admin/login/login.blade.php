<div class="w-full max-w-sm">
    <div class="mb-8 flex flex-col items-center text-center">
        <span class="grid h-16 place-items-center rounded-2xl bg-slate-900 px-5 shadow-sm">
            <img src="{{ asset('images/logo.webp') }}" alt="{{ config('site.name') }}" class="h-11 w-auto" width="82" height="44">
        </span>
        <h1 class="mt-6 text-xl font-semibold text-slate-900">Sign in to the admin panel</h1>
        <p class="mt-1 text-sm text-slate-500">{{ config('site.name') }}</p>
    </div>

    <form wire:submit="login" class="adm-card space-y-5 p-6 sm:p-8" novalidate>
        <div>
            <label for="email" class="adm-label">Email address</label>
            <input type="email" id="email" wire:model="email" autocomplete="username" autofocus required
                class="adm-input" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email') <p id="email-error" class="adm-error">{{ $message }}</p> @enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="adm-label">Password</label>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" type="password" id="password" wire:model="password" autocomplete="current-password" required
                    class="adm-input pr-10" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" @click="show = ! show" :aria-label="show ? 'Hide password' : 'Show password'" aria-label="Show password"
                    class="absolute inset-y-0 right-0 grid w-10 place-items-center text-slate-400 hover:text-slate-600">
                    <svg x-show="! show" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg x-show="show" x-cloak class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.4 5.2A10.4 10.4 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.1 3.9M6.6 6.6C3.8 8.4 2 12 2 12s3.6 7 10 7a9.6 9.6 0 0 0 5.4-1.6"/></svg>
                </button>
            </div>
            @error('password') <p id="password-error" class="adm-error">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" wire:model="remember" class="size-4 rounded border-slate-300 accent-slate-900">
            Keep me signed in
        </label>

        <button type="submit" class="adm-btn-primary w-full py-2.5" wire:loading.attr="disabled">
            <svg wire:loading wire:target="login" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            Sign in
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-slate-700">&larr; Back to website</a>
    </p>
</div>
