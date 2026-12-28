<div>
    <h1 class="text-2xl font-semibold text-slate-900">Settings</h1>
    <p class="mt-1 text-sm text-slate-500">Contact details and social links shown across the website.</p>

    <form wire:submit="save" class="mt-8 space-y-6">
        {{-- Contact details --}}
        <section class="adm-card grid gap-6 p-6 md:grid-cols-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Contact details</h2>
                <p class="mt-1 text-sm text-slate-500">Shown in the header, footer, contact page and call buttons.</p>
            </div>

            <div class="space-y-5 md:col-span-2 md:max-w-md">
                <div>
                    <label for="phone" class="adm-label">Phone number</label>
                    <input type="tel" id="phone" wire:model="phone" class="adm-input" placeholder="+1 352 729 5459" @error('phone') aria-invalid="true" @enderror>
                    @error('phone') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="adm-label">Email address</label>
                    <input type="email" id="email" wire:model="email" class="adm-input" @error('email') aria-invalid="true" @enderror>
                    @error('email') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="address" class="adm-label">Address</label>
                    <textarea id="address" wire:model="address" rows="2" class="adm-input" @error('address') aria-invalid="true" @enderror></textarea>
                    @error('address') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="license" class="adm-label">License number</label>
                    <input type="text" id="license" wire:model="license" class="adm-input" @error('license') aria-invalid="true" @enderror>
                    @error('license') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        {{-- Social links --}}
        <section class="adm-card grid gap-6 p-6 md:grid-cols-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Social links</h2>
                <p class="mt-1 text-sm text-slate-500">Leave a link empty to hide that icon on the website.</p>
            </div>

            <div class="space-y-5 md:col-span-2 md:max-w-md">
                @foreach (\App\Models\Setting::SOCIALS as $network)
                    <div wire:key="social-{{ $network }}">
                        <label for="social-{{ $network }}" class="adm-label">{{ $network === 'x' ? 'X (Twitter)' : ucfirst($network) }}</label>
                        <input type="url" id="social-{{ $network }}" wire:model="socials.{{ $network }}" class="adm-input" placeholder="https://" @error("socials.{$network}") aria-invalid="true" @enderror>
                        @error("socials.{$network}") <p class="adm-error">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="adm-btn-primary" wire:loading.attr="disabled" wire:target="save">Save settings</button>
        </div>
    </form>
</div>
