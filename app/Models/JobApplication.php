<?php

namespace App\Models;

use Database\Factories\JobApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int|null $job_opening_id
 * @property string $job_title
 * @property string $name
 * @property string $phone
 * @property string|null $email
 * @property string|null $resume_path
 * @property string|null $resume_name
 * @property string $status
 * @property Carbon|null $read_at
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read JobOpening|null $jobOpening
 */
#[Fillable(['job_opening_id', 'job_title', 'name', 'phone', 'email', 'resume_path', 'resume_name', 'status', 'ip_address'])]
class JobApplication extends Model
{
    /** @use HasFactory<JobApplicationFactory> */
    use HasFactory;

    /** Resumes are private: stored on the "local" disk (storage/app/private), never in public/. */
    public const RESUME_DISK = 'local';

    /** Job title stored for applications sent when no specific position was chosen. */
    public const GENERAL_TITLE = 'General Application';

    public const STATUSES = [
        'new' => 'New',
        'reviewing' => 'Reviewing',
        'shortlisted' => 'Shortlisted',
        'hired' => 'Hired',
        'rejected' => 'Rejected',
    ];

    protected static function booted(): void
    {
        // Remove the resume file along with the application.
        static::deleted(function (JobApplication $application) {
            if ($application->resume_path) {
                Storage::disk(self::RESUME_DISK)->delete($application->resume_path);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<JobOpening, $this>
     */
    public function jobOpening(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function markAsRead(): void
    {
        if ($this->isUnread()) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }

    public function hasResume(): bool
    {
        return $this->resume_path !== null && Storage::disk(self::RESUME_DISK)->exists($this->resume_path);
    }

    /**
     * @param  Builder<JobApplication>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('name', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('job_title', 'like', $like);
        });
    }
}
