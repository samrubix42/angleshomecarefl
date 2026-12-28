<?php

use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;

test('guests cannot open settings', function () {
    $this->get('/admin/settings')->assertRedirect('/admin/login');
});

test('settings page shows the saved values', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]))
        ->get('/admin/settings')
        ->assertOk()
        ->assertSee('+1 352 729 5459')
        ->assertSee('299995482');
});

test('admin can update settings and the website shows them', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    Livewire::test('pages::admin.settings')
        ->set('phone', '+1 (407) 555-0100')
        ->set('email', 'hello@example.com')
        ->set('address', '1 Main St, Orlando, FL')
        ->set('license', 'LIC-123')
        ->set('socials.instagram', 'https://instagram.com/new-handle')
        ->set('socials.pinterest', '')
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::get('phone'))->toBe('+1 (407) 555-0100')
        ->and(Setting::get('pinterest'))->toBeNull();

    Setting::applyToConfig();

    $this->get('/')
        ->assertOk()
        ->assertSee('+1 (407) 555-0100')
        ->assertSee('tel:+14075550100', false)
        ->assertSee('hello@example.com')
        ->assertSee('1 Main St, Orlando, FL')
        ->assertSee('LIC-123')
        ->assertSee('https://instagram.com/new-handle', false)
        ->assertDontSee('pinterest.com/angelshomecarefl', false);
});

test('settings are validated', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));

    Livewire::test('pages::admin.settings')
        ->set('phone', 'call me')
        ->set('email', 'not-an-email')
        ->set('address', '')
        ->set('socials.facebook', 'facebook')
        ->call('save')
        ->assertHasErrors(['phone', 'email', 'address', 'socials.facebook']);
});
