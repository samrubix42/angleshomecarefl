<?php

use App\Models\Enquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public Enquiry $enquiry;

    public string $status = '';

    public function mount(Enquiry $enquiry): void
    {
        $enquiry->markAsRead();

        $this->enquiry = $enquiry;
        $this->status = $enquiry->status;
    }

    public function updatedStatus(): void
    {
        $this->validate(['status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))]]);

        $this->enquiry->update(['status' => $this->status]);

        $this->dispatch('notify', message: 'Status changed to '.$this->enquiry->statusLabel().'.');
    }

    public function markUnread(): void
    {
        $this->enquiry->forceFill(['read_at' => null])->save();

        $this->redirectRoute('admin.enquiries.index', navigate: true);
    }

    public function delete(): void
    {
        $this->enquiry->delete();

        session()->flash('notify', 'Enquiry deleted.');

        $this->redirectRoute('admin.enquiries.index', navigate: true);
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Enquiry from '.$this->enquiry->name);
    }
};
