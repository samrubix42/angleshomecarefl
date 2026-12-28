<?php

use App\Models\JobApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

new class extends Component
{
    public JobApplication $application;

    public string $status = '';

    public function mount(JobApplication $application): void
    {
        $application->markAsRead();

        $this->application = $application;
        $this->status = $application->status;
    }

    public function updatedStatus(): void
    {
        $this->validate(['status' => ['required', Rule::in(array_keys(JobApplication::STATUSES))]]);

        $this->application->update(['status' => $this->status]);

        $this->dispatch('notify', message: 'Status changed to '.$this->application->statusLabel().'.');
    }

    public function downloadResume(): ?StreamedResponse
    {
        if (! $this->application->hasResume()) {
            $this->dispatch('notify', message: 'The resume file could not be found.');

            return null;
        }

        return Storage::disk(JobApplication::RESUME_DISK)->download(
            $this->application->resume_path,
            $this->application->resume_name ?? 'resume',
        );
    }

    public function markUnread(): void
    {
        $this->application->forceFill(['read_at' => null])->save();

        $this->redirectRoute('admin.applications.index', navigate: true);
    }

    public function delete(): void
    {
        $this->application->delete();

        session()->flash('notify', 'Application deleted.');

        $this->redirectRoute('admin.applications.index', navigate: true);
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Application from '.$this->application->name);
    }
};
