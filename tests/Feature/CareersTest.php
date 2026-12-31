<?php

use App\Mail\JobApplicationSubmitted;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function careersAdmin(): User
{
    return User::factory()->create(['is_admin' => true]);
}

/*
| Public website
*/

test('careers page lists only active jobs', function () {
    JobOpening::factory()->create(['title' => 'Open Caregiver Role']);
    JobOpening::factory()->inactive()->create(['title' => 'Hidden Old Role']);

    $this->get('/careers')
        ->assertOk()
        ->assertSee('Open Caregiver Role')
        ->assertDontSee('Hidden Old Role');
});

test('careers page shows a message when there are no openings', function () {
    $this->get('/careers')->assertOk()->assertSee('No open positions right now');
});

test('careers page shows a general application form when there are no openings', function () {
    $this->get('/careers')->assertOk()->assertSee('Submit Application');
});

test('anyone can send a general application when there are no openings', function () {
    Mail::fake();
    Storage::fake('local');
    config(['site.notify.careers' => ['hr@example.com']]);

    Livewire::test('job-application-form')
        ->set('name', 'Maria Lopez')
        ->set('phone', '(352) 555-0123')
        ->set('resume', UploadedFile::fake()->create('maria-cv.pdf', 200, 'application/pdf'))
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('sent', true);

    $application = JobApplication::sole();
    expect($application)
        ->job_opening_id->toBeNull()
        ->job_title->toBe(JobApplication::GENERAL_TITLE);

    Storage::disk('local')->assertExists($application->resume_path);
    Mail::assertSent(JobApplicationSubmitted::class, fn ($mail) => $mail->hasTo('hr@example.com'));
});

test('job page shows the details and the description', function () {
    $job = JobOpening::factory()->create([
        'experience' => '2+ years',
        'working_hours' => 'Mon-Fri, 9-5',
        'location' => 'Eustis, FL',
        'description' => '<h3>Responsibilities</h3><ul><li>Assist clients</li></ul>',
    ]);

    $this->get("/careers/{$job->slug}")
        ->assertOk()
        ->assertSee($job->title)
        ->assertSee('2+ years')
        ->assertSee('Mon-Fri, 9-5')
        ->assertSee('Eustis, FL')
        ->assertSee('<li>Assist clients</li>', false)
        ->assertSee('Submit Application');
});

test('inactive and unknown jobs return 404', function () {
    $job = JobOpening::factory()->inactive()->create();

    $this->get("/careers/{$job->slug}")->assertNotFound();
    $this->get('/careers/does-not-exist')->assertNotFound();
});

test('applying with a resume saves the application and emails the office', function () {
    Mail::fake();
    Storage::fake('local');
    config(['site.notify.contact' => ['office@example.com'], 'site.notify.careers' => ['hr@example.com', 'owner@example.com']]);
    $job = JobOpening::factory()->create();

    Livewire::test('job-application-form', ['jobId' => $job->id])
        ->set('name', 'Maria Lopez')
        ->set('phone', '(352) 555-0123')
        ->set('email', 'maria@example.com')
        ->set('resume', UploadedFile::fake()->create('maria-cv.pdf', 200, 'application/pdf'))
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('sent', true);

    $application = JobApplication::sole();
    expect($application)
        ->job_opening_id->toBe($job->id)
        ->job_title->toBe($job->title)
        ->name->toBe('Maria Lopez')
        ->resume_name->toBe('maria-cv.pdf');

    Storage::disk('local')->assertExists($application->resume_path);
    Mail::assertSent(JobApplicationSubmitted::class, fn ($mail) => $mail->hasTo('hr@example.com') && $mail->hasTo('owner@example.com') && ! $mail->hasTo('office@example.com'));
});

test('email and resume are optional', function () {
    Mail::fake();
    $job = JobOpening::factory()->create();

    Livewire::test('job-application-form', ['jobId' => $job->id])
        ->set('name', 'Sam')
        ->set('phone', '3525550100')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('sent', true);

    expect(JobApplication::sole())->email->toBeNull()->resume_path->toBeNull();
});

test('application form validates input', function () {
    Storage::fake('local');
    $job = JobOpening::factory()->create();

    Livewire::test('job-application-form', ['jobId' => $job->id])
        ->set('email', 'not-an-email')
        ->set('resume', UploadedFile::fake()->create('virus.exe', 10))
        ->call('submit')
        ->assertHasErrors(['name', 'phone', 'email', 'resume']);

    expect(JobApplication::count())->toBe(0);
});

test('cannot apply to a job that was made inactive', function () {
    $job = JobOpening::factory()->create();
    $component = Livewire::test('job-application-form', ['jobId' => $job->id]);

    $job->update(['is_active' => false]);

    $component->set('name', 'Sam')->set('phone', '3525550100')->call('submit')->assertHasErrors('form');

    expect(JobApplication::count())->toBe(0);
});

/*
| Admin
*/

test('career admin pages require login', function (string $url) {
    $this->get($url)->assertRedirect('/admin/login');
})->with(['/admin/careers', '/admin/careers/create', '/admin/applications']);

test('admin career pages render', function () {
    $job = JobOpening::factory()->create();
    $application = JobApplication::factory()->for($job)->create();

    $this->actingAs(careersAdmin());

    $this->get('/admin/careers')->assertOk()->assertSee($job->title);
    $this->get('/admin/careers/create')->assertOk()->assertSee('Publish job');
    $this->get("/admin/careers/{$job->id}/edit")->assertOk()->assertSee('Save changes');
    $this->get('/admin/applications')->assertOk()->assertSee($application->name);
    $this->get("/admin/applications/{$application->id}")->assertOk()->assertSee($application->phone);

    expect($application->fresh()->read_at)->not->toBeNull();
});

test('admin can create a job and the description is sanitized', function () {
    $this->actingAs(careersAdmin());

    Livewire::test('pages::admin.careers.form')
        ->set('title', 'Home Health Aide')
        ->set('experience', '1+ years')
        ->set('location', 'Mount Dora, FL')
        ->set('working_hours', 'Flexible shifts')
        ->set('description', '<p onclick="alert(1)">Great job</p><script>alert(1)</script><ul><li>Care</li></ul>')
        ->set('is_active', true)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect('/admin/careers');

    $job = JobOpening::sole();
    expect($job)
        ->slug->toBe('home-health-aide')
        ->experience->toBe('1+ years')
        ->working_hours->toBe('Flexible shifts')
        ->is_active->toBeTrue()
        ->and($job->description)->toContain('<li>Care</li>')->not->toContain('script')->not->toContain('onclick');
});

test('job title and description are required', function () {
    $this->actingAs(careersAdmin());

    Livewire::test('pages::admin.careers.form')
        ->set('description', '<p>   </p>')
        ->call('save')
        ->assertHasErrors(['title']);

    Livewire::test('pages::admin.careers.form')
        ->set('title', 'Aide')
        ->set('description', '<p>&nbsp;</p>')
        ->call('save')
        ->assertHasErrors(['description']);
});

test('admin can edit a job and duplicate titles get unique slugs', function () {
    $this->actingAs(careersAdmin());
    JobOpening::factory()->create(['title' => 'Caregiver', 'slug' => 'caregiver']);
    $job = JobOpening::factory()->create();

    Livewire::test('pages::admin.careers.form', ['job' => $job])
        ->assertSet('title', $job->title)
        ->set('title', 'Caregiver')
        ->set('slug', '')
        ->call('save')
        ->assertHasNoErrors();

    expect($job->fresh())->title->toBe('Caregiver')->slug->toBe('caregiver-2');
});

test('admin can toggle a job active and inactive, and delete it', function () {
    $this->actingAs(careersAdmin());
    $job = JobOpening::factory()->create();
    JobApplication::factory()->for($job)->create();

    Livewire::test('pages::admin.careers.index')->call('toggleActive', $job->id)->assertDispatched('notify');
    expect($job->fresh()->is_active)->toBeFalse();

    Livewire::test('pages::admin.careers.index')->call('toggleActive', $job->id);
    expect($job->fresh()->is_active)->toBeTrue();

    Livewire::test('pages::admin.careers.index')->call('delete', $job->id);
    expect(JobOpening::count())->toBe(0)
        ->and(JobApplication::sole()->job_opening_id)->toBeNull();
});

test('applications can be filtered by job and status', function () {
    $this->actingAs(careersAdmin());
    $aide = JobOpening::factory()->create(['title' => 'Aide']);
    $cna = JobOpening::factory()->create(['title' => 'CNA']);
    JobApplication::factory()->for($aide)->create(['name' => 'Alice Aide', 'job_title' => 'Aide']);
    JobApplication::factory()->for($cna)->create(['name' => 'Carl Cna', 'job_title' => 'CNA', 'status' => 'shortlisted']);

    Livewire::test('pages::admin.applications.index')
        ->set('job', (string) $aide->id)
        ->assertSee('Alice Aide')
        ->assertDontSee('Carl Cna')
        ->set('job', '')
        ->call('setStatus', 'shortlisted')
        ->assertSee('Carl Cna')
        ->assertDontSee('Alice Aide');
});

test('admin can download the resume, change status and delete an application', function () {
    Storage::fake('local');
    $this->actingAs(careersAdmin());
    $path = UploadedFile::fake()->create('cv.pdf', 50)->store('resumes', 'local');
    $application = JobApplication::factory()->create(['resume_path' => $path, 'resume_name' => 'cv.pdf']);

    Livewire::test('pages::admin.applications.show', ['application' => $application])
        ->call('downloadResume')
        ->assertFileDownloaded('cv.pdf');

    Livewire::test('pages::admin.applications.show', ['application' => $application])
        ->set('status', 'hired')
        ->assertDispatched('notify');
    expect($application->fresh()->status)->toBe('hired');

    Livewire::test('pages::admin.applications.show', ['application' => $application])
        ->call('delete')
        ->assertRedirect('/admin/applications');

    expect(JobApplication::count())->toBe(0);
    Storage::disk('local')->assertMissing($path);
});
