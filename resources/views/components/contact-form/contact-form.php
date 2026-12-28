<?php

use App\Mail\ContactFormSubmitted;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    /** Prefix for element ids, so the page form and the modal form can share a page. */
    #[Locked]
    public string $idPrefix = 'contact';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $service = '';

    public string $message = '';

    public bool $sent = false;

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-().\s]{7,30}$/'],
            'service' => ['required', 'string', Rule::in(array_keys(config('site.services')))],
            'message' => ['required', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'service.in' => 'Please choose one of our services.',
            'service.required' => 'Please choose a service.',
        ];
    }

    public function submit(): void
    {
        $key = 'contact-form:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('form', 'Too many messages sent. Please wait a minute or call us directly.');

            return;
        }

        $data = $this->validate();

        RateLimiter::hit($key, 60);

        // Save first so an enquiry is never lost, even if email delivery fails.
        Enquiry::create([...$data, 'ip_address' => request()->ip()]);

        try {
            Mail::to(config('site.notify.contact'))->send(new ContactFormSubmitted($data));
        } catch (Throwable $e) {
            report($e);
        }

        $this->reset('name', 'email', 'phone', 'service', 'message');
        $this->sent = true;
    }

    public function sendAnother(): void
    {
        $this->sent = false;
    }
};
