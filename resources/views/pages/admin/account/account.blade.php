<div>
    <h1 class="text-2xl font-semibold text-slate-900">Account</h1>
    <p class="mt-1 text-sm text-slate-500">Manage your admin login details.</p>

    <div class="mt-8 space-y-6">
        {{-- Profile --}}
        <section class="adm-card grid gap-6 p-6 md:grid-cols-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Profile</h2>
                <p class="mt-1 text-sm text-slate-500">Your name and the email you sign in with.</p>
            </div>

            <form wire:submit="updateProfile" class="space-y-5 md:col-span-2 md:max-w-md">
                <div>
                    <label for="name" class="adm-label">Name</label>
                    <input type="text" id="name" wire:model="name" autocomplete="name" class="adm-input" @error('name') aria-invalid="true" @enderror>
                    @error('name') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="adm-label">Email address</label>
                    <input type="email" id="email" wire:model="email" autocomplete="username" class="adm-input" @error('email') aria-invalid="true" @enderror>
                    @error('email') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="adm-btn-primary" wire:loading.attr="disabled" wire:target="updateProfile">Save changes</button>
            </form>
        </section>

        {{-- Password --}}
        <section class="adm-card grid gap-6 p-6 md:grid-cols-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Password</h2>
                <p class="mt-1 text-sm text-slate-500">Use a long, unique password you don’t use anywhere else.</p>
            </div>

            <form wire:submit="updatePassword" class="space-y-5 md:col-span-2 md:max-w-md">
                <div>
                    <label for="current_password" class="adm-label">Current password</label>
                    <input type="password" id="current_password" wire:model="current_password" autocomplete="current-password" class="adm-input" @error('current_password') aria-invalid="true" @enderror>
                    @error('current_password') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="adm-label">New password</label>
                    <input type="password" id="password" wire:model="password" autocomplete="new-password" class="adm-input" @error('password') aria-invalid="true" @enderror>
                    @error('password') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="adm-label">Confirm new password</label>
                    <input type="password" id="password_confirmation" wire:model="password_confirmation" autocomplete="new-password" class="adm-input">
                </div>
                <button type="submit" class="adm-btn-primary" wire:loading.attr="disabled" wire:target="updatePassword">Update password</button>
            </form>
        </section>
    </div>
</div>
