<?php

use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()
            ->title('Contact Us')
            ->layoutData(['description' => 'Contact Angels Home Care in Mount Dora, FL. Call '.config('site.phone').' or send us a message about in-home care for your loved one.']);
    }
};
