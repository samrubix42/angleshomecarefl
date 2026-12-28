<?php

use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()->title('Services')
            ->layoutData(['description' => 'In-home care services in Mount Dora, FL: personal hygiene, medication reminders, meal prep, transportation, companionship, light housework, special and transitional care.']);
    }
};
