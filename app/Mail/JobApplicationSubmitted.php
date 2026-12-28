<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobApplicationSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public JobApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: $this->application->email ? [new Address($this->application->email, $this->application->name)] : [],
            subject: "New job application: {$this->application->job_title} - {$this->application->name}",
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.job-application');
    }
}
