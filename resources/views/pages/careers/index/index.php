<?php

use App\Models\JobOpening;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view([
            'jobs' => JobOpening::active()->latest()->get(),
        ])
            ->title('Careers')
            ->layoutData(['description' => 'Join the Angels Home Care team in Mount Dora, FL. See our open caregiver and home care positions and apply online.']);
    }
};
