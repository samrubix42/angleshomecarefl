<?php

use App\Models\JobOpening;
use App\Support\Html;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public ?int $jobId = null;

    public string $title = '';

    public string $slug = '';

    public string $experience = '';

    public string $location = '';

    public string $working_hours = '';

    public string $description = '';

    public bool $is_active = true;

    public function mount(?JobOpening $job = null): void
    {
        if ($job?->exists) {
            $this->jobId = $job->id;
            $this->fill($job->only('title', 'slug', 'description', 'is_active'));
            $this->experience = (string) $job->experience;
            $this->location = (string) $job->location;
            $this->working_hours = (string) $job->working_hours;
        } else {
            $this->location = 'Mount Dora, FL';
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash', Rule::unique('job_openings', 'slug')->ignore($this->jobId)],
            'experience' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'working_hours' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:100000'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return ['description' => 'job description', 'slug' => 'URL'];
    }

    public function save(): void
    {
        $data = $this->validate();

        $data['description'] = Html::clean($data['description']);

        // Editor "empty" content is usually <p>&nbsp;</p>, so ignore tags, entities and all whitespace.
        if (preg_replace('/[\s\x{00A0}]+/u', '', html_entity_decode(strip_tags($data['description']), ENT_QUOTES | ENT_HTML5)) === '') {
            $this->addError('description', 'The job description field is required.');

            return;
        }

        $data['slug'] = filled($data['slug']) ? Str::slug($data['slug']) : JobOpening::uniqueSlug($data['title'], $this->jobId);
        $data['experience'] = $data['experience'] ?: null;
        $data['location'] = $data['location'] ?: null;
        $data['working_hours'] = $data['working_hours'] ?: null;

        JobOpening::updateOrCreate(['id' => $this->jobId], $data);

        session()->flash('notify', $this->jobId ? 'Job updated.' : 'Job created.');

        $this->redirectRoute('admin.careers.index', navigate: true);
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title($this->jobId ? 'Edit job' : 'New job');
    }
};
