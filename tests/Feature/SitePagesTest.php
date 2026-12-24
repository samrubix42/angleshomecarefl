<?php

use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Mail;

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

test('every blog post renders', function () {
    foreach (config('site.blogs') as $slug => $blog) {
        $this->get("/blogs/{$slug}")->assertOk()->assertSee('Conclusion');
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

test('contact form sends an email', function () {
    Mail::fake();

    $this->post('/contact-us', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '(352) 555-0100',
        'service' => 'companionship',
        'message' => 'I would like care for my mother.',
    ])->assertRedirect('/contact-us')->assertSessionHas('status');

    Mail::assertSent(ContactFormSubmitted::class, function (ContactFormSubmitted $mail) {
        return $mail->hasTo(config('site.email')) && $mail->data['name'] === 'Jane Doe';
    });
});

test('contact form validates input', function () {
    Mail::fake();

    $this->post('/contact-us', ['email' => 'not-an-email', 'service' => 'hacking'])
        ->assertSessionHasErrors(['name', 'email', 'phone', 'service', 'message']);

    Mail::assertNothingSent();
});
