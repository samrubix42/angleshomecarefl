<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactFormSubmitted;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        Mail::to(config('site.email'))->send(new ContactFormSubmitted($request->validated()));

        return redirect()
            ->route('contact')
            ->with('status', 'Thank you! Your message has been sent. We will contact you shortly.');
    }
}
