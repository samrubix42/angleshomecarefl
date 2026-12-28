<?php

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public string $license = '';

    /** @var array<string, string> */
    public array $socials = [];

    public function mount(): void
    {
        $values = Setting::values();

        $this->phone = (string) ($values['phone'] ?? config('site.phone'));
        $this->email = (string) ($values['email'] ?? config('site.email'));
        $this->address = (string) ($values['address'] ?? config('site.address'));
        $this->license = (string) ($values['license'] ?? config('site.license'));

        foreach (Setting::SOCIALS as $network) {
            $this->socials[$network] = (string) ($values[$network] ?? config("site.socials.{$network}", ''));
        }
    }

    public function save(): void
    {
        $validated = $this->validate([
            'phone' => ['required', 'string', 'max:50', 'regex:/^[0-9+()\-.\s]+$/'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'license' => ['required', 'string', 'max:100'],
            'socials.*' => ['nullable', 'url:http,https', 'max:255'],
        ], [
            'phone.regex' => 'Use only numbers, spaces, +, -, ( ) or dots.',
            'socials.*.url' => 'Enter a full link starting with https://',
        ]);

        Setting::put([
            'phone' => trim($validated['phone']),
            'email' => trim($validated['email']),
            'address' => trim($validated['address']),
            'license' => trim($validated['license']),
            ...array_map(fn ($url) => filled($url) ? trim($url) : null, $validated['socials'] ?? []),
        ]);

        $this->dispatch('notify', message: 'Settings saved.');
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Settings');
    }
};
