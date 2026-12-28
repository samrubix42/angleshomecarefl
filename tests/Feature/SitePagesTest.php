<?php

use App\Mail\ContactFormSubmitted;
use App\Models\Blog;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

test('static pages render', function (string $url, string $text) {
    $this->get($url)->assertOk()->assertSee($text, false);
})->with([
    'home' => ['/', 'Our Services'],
    'about' => ['/about-us', 'Why Choose Us?'],
    'services' => ['/service', 'Dressing &amp; Personal Hygiene'],
    'blogs' => ['/blogs', 'Explore Our Blogs'],
    'contact' => ['/contact-us', 'Connect with us'],
]);

test('every service page renders its items', function () {
    foreach (config('site.services') as $slug => $service) {
        $this->get("/service/{$slug}")
            ->assertOk()
            ->assertSee(e($service['items'][0]), false);
    }
});

test('the old website posts are imported and render', function () {
    expect(Blog::count())->toBe(3);

    foreach (Blog::all() as $blog) {
        $this->get("/blogs/{$blog->slug}")->assertOk()->assertSee('Conclusion');
    }
});

test('unknown service and blog slugs return 404', function () {
    $this->get('/service/does-not-exist')->assertNotFound();
    $this->get('/blogs/does-not-exist')->assertNotFound();
});

test('old title-based blog urls redirect to the clean slug', function () {
    $this->get('/blogs/'.rawurlencode('The Role of In-Home Care in Alzheimer’s and Dementia Support'))
        ->assertRedirect('/blogs/the-role-of-in-home-care-in-alzheimers-and-dementia-support')
        ->assertStatus(301);
});

test('contact form saves the enquiry and sends an email', function () {
    Mail::fake();
    config(['site.notify.contact' => ['office@example.com'], 'site.notify.careers' => ['hr@example.com']]);

    Livewire::test('contact-form')
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('phone', '(352) 555-0100')
        ->set('service', 'companionship')
        ->set('message', 'I would like care for my mother.')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('sent', true)
        ->assertSet('name', '');

    expect(Enquiry::sole())
        ->name->toBe('Jane Doe')
        ->service->toBe('companionship')
        ->status->toBe('new')
        ->read_at->toBeNull();

    Mail::assertSent(ContactFormSubmitted::class, function (ContactFormSubmitted $mail) {
        return $mail->hasTo('office@example.com') && ! $mail->hasTo('hr@example.com') && $mail->data['name'] === 'Jane Doe';
    });
});

test('contact form validates input', function () {
    Mail::fake();

    Livewire::test('contact-form')
        ->set('email', 'not-an-email')
        ->set('service', 'hacking')
        ->call('submit')
        ->assertHasErrors(['name', 'email', 'phone', 'service', 'message']);

    expect(Enquiry::count())->toBe(0);
    Mail::assertNothingSent();
});

test('enquiry is still saved when the email fails', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

    Livewire::test('contact-form')
        ->set(['name' => 'Jo', 'email' => 'jo@example.com', 'phone' => '3525550100', 'service' => 'transportation', 'message' => 'Hi'])
        ->call('submit')
        ->assertSet('sent', true);

    expect(Enquiry::count())->toBe(1);
});

test('contact form is rate limited', function () {
    Mail::fake();
    $valid = ['name' => 'Jo', 'email' => 'jo@example.com', 'phone' => '3525550100', 'service' => 'transportation', 'message' => 'Hi'];

    foreach (range(1, 5) as $i) {
        Livewire::test('contact-form')->set($valid)->call('submit')->assertSet('sent', true);
    }

    Livewire::test('contact-form')->set($valid)->call('submit')->assertHasErrors('form');

    expect(Enquiry::count())->toBe(5);
});

test('every page includes the contact modal', function () {
    $this->get('/')->assertOk()->assertSee('How can we help your family?');
});
