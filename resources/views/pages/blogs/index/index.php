<?php

use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view()->title('Blog')
            ->layoutData(['description' => 'Articles from Angels Home Care on in-home care, dementia support, recovery after surgery, and knowing when a loved one needs help.']);
    }
};
