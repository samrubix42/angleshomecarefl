<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Local demo data only (admin@example.com / password).
     * On the live server create the real admin with: php artisan admin:create
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Demo Admin',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);

        Enquiry::factory()->count(24)->sequence(fn ($s) => [
            'status' => ['new', 'new', 'contacted', 'closed'][$s->index % 4],
            'read_at' => $s->index % 4 === 0 ? null : now(),
            'created_at' => now()->subHours($s->index * 9),
        ])->create();

        $jobs = collect([
            JobOpening::factory()->create(['title' => 'Home Health Aide', 'slug' => 'home-health-aide']),
            JobOpening::factory()->create(['title' => 'Certified Nursing Assistant (CNA)', 'slug' => 'certified-nursing-assistant']),
            JobOpening::factory()->inactive()->create(['title' => 'Live-in Caregiver', 'slug' => 'live-in-caregiver']),
        ]);

        $jobs->each(fn (JobOpening $job) => JobApplication::factory()->count(3)->for($job)->create(['job_title' => $job->title]));
    }
}
