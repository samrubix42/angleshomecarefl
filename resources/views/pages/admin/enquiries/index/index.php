<?php

use App\Models\Enquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

new class extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setStatus(string $status): void
    {
        $this->status = array_key_exists($status, Enquiry::STATUSES) ? $status : '';
        $this->resetPage();
    }

    /**
     * @return Builder<Enquiry>
     */
    protected function query()
    {
        return Enquiry::query()
            ->search($this->search)
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status));
    }

    /**
     * @return LengthAwarePaginator<int, Enquiry>
     */
    #[Computed]
    public function enquiries(): LengthAwarePaginator
    {
        return $this->query()->latest()->paginate(15);
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function counts(): array
    {
        $counts = Enquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return ['' => (int) $counts->sum()] + collect(Enquiry::STATUSES)->map(fn ($l, $key) => (int) ($counts[$key] ?? 0))->all();
    }

    public function export(): StreamedResponse
    {
        $rows = $this->query()->latest()->cursor();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Received', 'Name', 'Email', 'Phone', 'Service', 'Status', 'Message']);

            foreach ($rows as $e) {
                fputcsv($out, [$e->id, $e->created_at?->format('Y-m-d H:i'), $e->name, $e->email, $e->phone, $e->service_title, $e->statusLabel(), $e->message]);
            }

            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function delete(int $id): void
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();

        // Step back if that was the last row on this page.
        unset($this->enquiries, $this->counts);
        if ($this->enquiries->isEmpty() && $this->getPage() > 1) {
            $this->previousPage();
        }

        $this->dispatch('notify', message: "Enquiry from {$enquiry->name} deleted.");
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Enquiries');
    }
};
