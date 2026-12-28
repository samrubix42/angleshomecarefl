<?php

use App\Models\JobOpening;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public int $jobId;

    public function mount(string $slug): void
    {
        $this->jobId = JobOpening::active()->where('slug', $slug)->firstOrFail()->id;
    }

    public function render(): View
    {
        $job = JobOpening::findOrFail($this->jobId);

        return $this->view(['job' => $job])
            ->title($job->title.' - Careers')
            ->layoutData(['description' => $job->excerpt(155)]);
    }
};
