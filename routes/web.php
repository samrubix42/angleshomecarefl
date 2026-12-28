<?php

use App\Http\Controllers\Admin\LogoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website (Livewire full-page components in resources/views/pages)
|--------------------------------------------------------------------------
*/

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/about-us', 'pages::about')->name('about');

Route::livewire('/service', 'pages::services.index')->name('services.index');
Route::livewire('/service/{slug}', 'pages::services.show')->name('services.show');

Route::livewire('/blogs', 'pages::blogs.index')->name('blogs.index');
Route::livewire('/blogs/{slug}', 'pages::blogs.show')->name('blogs.show');

Route::livewire('/careers', 'pages::careers.index')->name('careers.index');
Route::livewire('/careers/{slug}', 'pages::careers.show')->name('careers.show');

Route::livewire('/contact-us', 'pages::contact')->name('contact');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::livewire('/login', 'pages::admin.login')->name('login');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::livewire('/', 'pages::admin.dashboard')->name('dashboard');
        Route::livewire('/enquiries', 'pages::admin.enquiries.index')->name('enquiries.index');
        Route::livewire('/enquiries/{enquiry}', 'pages::admin.enquiries.show')->name('enquiries.show');

        Route::livewire('/careers', 'pages::admin.careers.index')->name('careers.index');
        Route::livewire('/careers/create', 'pages::admin.careers.form')->name('careers.create');
        Route::livewire('/careers/{job}/edit', 'pages::admin.careers.form')->name('careers.edit');

        Route::livewire('/applications', 'pages::admin.applications.index')->name('applications.index');
        Route::livewire('/applications/{application}', 'pages::admin.applications.show')->name('applications.show');

        Route::livewire('/blogs', 'pages::admin.blogs.index')->name('blogs.index');
        Route::livewire('/blogs/create', 'pages::admin.blogs.form')->name('blogs.create');
        Route::livewire('/blogs/{blog}/edit', 'pages::admin.blogs.form')->name('blogs.edit');
        Route::livewire('/blog-categories', 'pages::admin.blog-categories')->name('blog-categories.index');

        Route::livewire('/settings', 'pages::admin.settings')->name('settings');
        Route::livewire('/account', 'pages::admin.account')->name('account');
        Route::post('/logout', LogoutController::class)->name('logout');
    });
});
