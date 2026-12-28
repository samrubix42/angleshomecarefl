<?php

use App\Models\Blog;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        return $this->view([
            'blogs' => Blog::active()->with('category')->latestPublished()->limit(3)->get(),
        ])
            ->layoutData(['description' => 'Angels Home Care provides compassionate, personalized in-home care for seniors in Mount Dora, Florida and the surrounding area: personal care, medication reminders, meal prep, companionship, transportation and more.']);
    }
};
