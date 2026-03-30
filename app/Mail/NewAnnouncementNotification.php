<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewAnnouncementNotification extends Mailable implements ShouldQueue
{
    use Queueable;

    /**
    * @var array<string,mixed>
    */
    public array $announcement;

    public function __construct($announcement)
    {
        // Accept model or array; store as array for safe serialization
        $this->announcement = is_array($announcement) ? $announcement : $announcement->toArray();
    }

    public function envelope(): Envelope
    {
        $title = $this->announcement['title'] ?? 'New Announcement';

        return new Envelope(
            subject: 'New Announcement: ' . $title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-announcement-notification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}






