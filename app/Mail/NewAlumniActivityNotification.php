<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewAlumniActivityNotification extends Mailable implements ShouldQueue
{
    use Queueable;

    /**
    * @var array<string,mixed>
    */
    public array $activity;

    public function __construct($activity)
    {
        $this->activity = is_array($activity) ? $activity : $activity->toArray();
    }

    public function envelope(): Envelope
    {
        $title = $this->activity['title'] ?? 'Alumni Activity';

        return new Envelope(
            subject: 'New Alumni Activity: ' . $title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-alumni-activity-notification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}






