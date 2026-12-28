<?php

use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()->title('About Us')
            ->layoutData(['description' => 'Angels Home Care is a Mount Dora, Florida team providing compassionate, personalized in-home care for seniors and individuals with specialized needs.']);
    }
};
