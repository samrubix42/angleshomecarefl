<?php

use App\Models\Enquiry;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

function admin(): User
{
    return User::factory()->create(['is_admin' => true]);
}

test('guests are redirected to the admin login', function (string $url) {
    $this->get($url)->assertRedirect('/admin/login');
})->with(['/admin', '/admin/enquiries', '/admin/account']);

test('login page renders', function () {
    $this->get('/admin/login')->assertOk()->assertSee('Sign in to the admin panel');
});

test('admin can log in', function () {
    $user = admin();

    Livewire::test('pages::admin.login')
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);
});

test('wrong password is rejected', function () {
    $user = admin();

    Livewire::test('pages::admin.login')
        ->set('email', $user->email)
        ->set('password', 'wrong')
        ->call('login')
        ->assertHasErrors('email');

    $this->assertGuest();
});

test('non-admin users cannot log in', function () {
    $user = User::factory()->create(['is_admin' => false]);

    Livewire::test('pages::admin.login')
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertHasErrors('email');

    $this->assertGuest();
});

test('a logged in non-admin is kicked out of the panel', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin')
        ->assertRedirect('/admin/login');

    $this->assertGuest();
});

test('admin pages render', function () {
    Enquiry::factory()->count(3)->create();

    $this->actingAs(admin());

    $this->get('/admin')->assertOk()->assertSee('Recent enquiries');
    $this->get('/admin/enquiries')->assertOk()->assertSee(Enquiry::first()->name);
    $this->get('/admin/account')->assertOk()->assertSee('Update password');
});

test('opening an enquiry marks it as read', function () {
    $enquiry = Enquiry::factory()->create();

    $this->actingAs(admin())->get("/admin/enquiries/{$enquiry->id}")->assertOk()->assertSee($enquiry->message);

    expect($enquiry->fresh()->read_at)->not->toBeNull();
});

test('enquiries can be searched and filtered', function () {
    Enquiry::factory()->create(['name' => 'Alice Smith', 'status' => 'new']);
    Enquiry::factory()->create(['name' => 'Bob Jones', 'status' => 'closed']);

    $this->actingAs(admin());

    Livewire::test('pages::admin.enquiries.index')
        ->set('search', 'Alice')
        ->assertSee('Alice Smith')
        ->assertDontSee('Bob Jones')
        ->set('search', '')
        ->call('setStatus', 'closed')
        ->assertSee('Bob Jones')
        ->assertDontSee('Alice Smith');
});

test('enquiry status can be changed and it can be deleted', function () {
    $enquiry = Enquiry::factory()->create();

    $this->actingAs(admin());

    Livewire::test('pages::admin.enquiries.show', ['enquiry' => $enquiry])
        ->set('status', 'contacted')
        ->assertDispatched('notify');

    expect($enquiry->fresh()->status)->toBe('contacted');

    Livewire::test('pages::admin.enquiries.show', ['enquiry' => $enquiry])
        ->set('status', 'bogus')
        ->assertHasErrors('status');

    Livewire::test('pages::admin.enquiries.show', ['enquiry' => $enquiry])
        ->call('delete')
        ->assertRedirect('/admin/enquiries');

    expect(Enquiry::count())->toBe(0);
});

test('admin can change their password', function () {
    $user = admin();
    $this->actingAs($user);

    Livewire::test('pages::admin.account')
        ->set('current_password', 'wrong')
        ->set('password', 'new-secret-password')
        ->set('password_confirmation', 'new-secret-password')
        ->call('updatePassword')
        ->assertHasErrors('current_password');

    Livewire::test('pages::admin.account')
        ->set('current_password', 'password')
        ->set('password', 'new-secret-password')
        ->set('password_confirmation', 'new-secret-password')
        ->call('updatePassword')
        ->assertHasNoErrors();

    expect(Hash::check('new-secret-password', $user->fresh()->password))->toBeTrue();
});

test('admin can log out', function () {
    $this->actingAs(admin())->post('/admin/logout')->assertRedirect('/admin/login');

    $this->assertGuest();
});

test('admin:create command creates an admin', function () {
    $this->artisan('admin:create', ['--name' => 'Owner', '--email' => 'Owner@Example.com', '--password' => 'secret-password-1'])
        ->assertSuccessful();

    $user = User::where('email', 'owner@example.com')->sole();
    expect($user->is_admin)->toBeTrue()
        ->and(Hash::check('secret-password-1', $user->password))->toBeTrue();
});

test('delete buttons open the confirm modal instead of deleting straight away', function () {
    $enquiry = Enquiry::factory()->create(['name' => "Jo O'Brien"]);

    $this->actingAs(admin())
        ->get("/admin/enquiries/{$enquiry->id}")
        ->assertOk()
        ->assertSee('aria-labelledby="confirm-title"', false)
        ->assertSee("\$dispatch('confirm'", false)
        ->assertDontSee('wire:confirm', false);
});

test('enquiries and applications can be deleted from their lists', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $enquiry = Enquiry::factory()->create(['name' => 'List Delete Person']);
    $application = JobApplication::factory()->create(['name' => 'List Delete Applicant']);

    Livewire::test('pages::admin.enquiries.index')
        ->assertSeeHtml("\$wire.delete({$enquiry->id})")
        ->call('delete', $enquiry->id)
        ->assertDispatched('notify')
        ->assertDontSee('List Delete Person');

    Livewire::test('pages::admin.applications.index')
        ->assertSeeHtml("\$wire.delete({$application->id})")
        ->call('delete', $application->id)
        ->assertDispatched('notify')
        ->assertDontSee('List Delete Applicant');

    expect(Enquiry::find($enquiry->id))->toBeNull()
        ->and(JobApplication::find($application->id))->toBeNull();
});
