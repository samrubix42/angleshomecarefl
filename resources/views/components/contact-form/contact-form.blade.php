@php
    $fid = fn (string $field): string => $idPrefix.'-'.$field;
    $inputs = [
        ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'autocomplete' => 'name'],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email'],
        ['name' => 'phone', 'label' => 'Phone Number', 'type' => 'tel', 'autocomplete' => 'tel'],
    ];
@endphp

<div>
    @if ($sent)
        <div role="status" class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-6 text-center">
            <span class="mx-auto grid size-12 place-items-center rounded-full bg-emerald-500/20 text-emerald-300">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
            </span>
            <p class="mt-4 text-lg font-bold text-white">Thank you! Your message has been sent.</p>
            <p class="mt-1 text-sm text-emerald-100/80">Our care team will contact you shortly.</p>
            <button type="button" wire:click="sendAnother" class="mt-5 text-sm font-semibold text-gold hover:underline">Send another message</button>
        </div>
    @else
        <form wire:submit="submit" novalidate class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            @error('form')
                <div role="alert" class="rounded-lg border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-200 sm:col-span-2">{{ $message }}</div>
            @enderror

            @foreach ($inputs as $input)
                <div wire:key="{{ $fid($input['name']) }}">
                    <label for="{{ $fid($input['name']) }}" class="mb-2 block text-sm font-semibold text-white">{{ $input['label'] }} <span class="text-gold">*</span></label>
                    <input type="{{ $input['type'] }}" id="{{ $fid($input['name']) }}" wire:model="{{ $input['name'] }}" required autocomplete="{{ $input['autocomplete'] }}"
                        class="form-input" aria-describedby="{{ $fid($input['name']) }}-error" @error($input['name']) aria-invalid="true" @enderror>
                    @error($input['name']) <p id="{{ $fid($input['name']) }}-error" class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
            @endforeach

            <div>
                <label for="{{ $fid('service') }}" class="mb-2 block text-sm font-semibold text-white">Choose Services <span class="text-gold">*</span></label>
                <select id="{{ $fid('service') }}" wire:model="service" required class="form-input" aria-describedby="{{ $fid('service') }}-error" @error('service') aria-invalid="true" @enderror>
                    <option value="">Select a service</option>
                    @foreach (config('site.services') as $slug => $item)
                        <option wire:key="opt-{{ $slug }}" value="{{ $slug }}">{{ $item['title'] }}</option>
                    @endforeach
                </select>
                @error('service') <p id="{{ $fid('service') }}-error" class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="{{ $fid('message') }}" class="mb-2 block text-sm font-semibold text-white">Message <span class="text-gold">*</span></label>
                <textarea id="{{ $fid('message') }}" wire:model="message" rows="5" required class="form-input" aria-describedby="{{ $fid('message') }}-error" @error('message') aria-invalid="true" @enderror></textarea>
                @error('message') <p id="{{ $fid('message') }}-error" class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <button type="submit" wire:loading.attr="disabled" class="btn-gold w-full disabled:cursor-wait disabled:opacity-70 sm:w-auto">
                    <svg wire:loading wire:target="submit" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span wire:loading.remove wire:target="submit">Submit Now</span>
                    <span wire:loading wire:target="submit">Sending…</span>
                </button>
            </div>
        </form>
    @endif
</div>
