<?php

use App\Mail\JobApplicationSubmitted;
use App\Models\JobApplication;
use App\Models\JobOpening;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $jobId = null;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    /** @var TemporaryUploadedFile|null */
    public $resume = null;

    public bool $sent = false;

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-().\s]{7,30}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'resume.mimes' => 'Please upload your resume as a PDF or Word document.',
            'resume.max' => 'The resume must be smaller than 5 MB.',
        ];
    }

    public function updatedResume(): void
    {
        $this->validateOnly('resume');
    }

    public function removeResume(): void
    {
        $this->resume = null;
        $this->resetValidation('resume');
    }

    public function submit(): void
    {
        $key = 'job-application:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('form', 'Too many applications sent. Please wait a minute and try again.');

            return;
        }

        $data = $this->validate();

        $job = $this->jobId ? JobOpening::active()->find($this->jobId) : null;

        if ($this->jobId && ! $job) {
            $this->addError('form', 'Sorry, this position is no longer accepting applications.');

            return;
        }

        RateLimiter::hit($key, 60);

        $application = JobApplication::create([
            'job_opening_id' => $job?->id,
            'job_title' => $job?->title ?? JobApplication::GENERAL_TITLE,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?: null,
            'resume_path' => $this->resume?->store('resumes', JobApplication::RESUME_DISK),
            'resume_name' => $this->resume?->getClientOriginalName(),
            'ip_address' => request()->ip(),
        ]);

        try {
            Mail::to(config('site.notify.careers'))->send(new JobApplicationSubmitted($application));
        } catch (Throwable $e) {
            report($e);
        }

        $this->reset('name', 'phone', 'email', 'resume');
        $this->sent = true;
    }
};
