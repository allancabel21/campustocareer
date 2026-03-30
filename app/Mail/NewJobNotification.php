<?php

namespace App\Mail;

use App\Models\JobPosting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewJobNotification extends Mailable implements ShouldQueue
{
    use Queueable;

    /** @var int */
    protected $jobPostingId;

    /** @var array */
    public $jobData;

    /** @var JobPosting|null */
    public $jobPosting;

    /**
     * Create a new message instance.
     */
    public function __construct(JobPosting $jobPosting)
    {
        $jobPosting->loadMissing('postedBy');

        $this->jobPostingId = $jobPosting->id;
        $this->jobData = $jobPosting->toArray();
        $this->jobPosting = $jobPosting;
    }

    /**
     * Rehydrate the job posting when the job runs.
     */
    protected function ensureJobPosting(): void
    {
        if ($this->jobPosting instanceof JobPosting) {
            return;
        }

        // Fetch fresh record; if missing, create a non-persisted instance from stored data
        $fresh = JobPosting::find($this->jobPostingId);
        if ($fresh) {
            $fresh->loadMissing('postedBy');
            $this->jobPosting = $fresh;
            $this->jobData = $fresh->toArray();
            return;
        }

        // Build a transient model so view rendering still works without failing the queue
        $this->jobPosting = new JobPosting($this->jobData ?? []);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $this->ensureJobPosting();

        return new Envelope(
            subject: 'New Job Opportunity: ' . ($this->jobPosting->title ?? 'New Job')
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $this->ensureJobPosting();

        return new Content(
            view: 'emails.new-job-notification',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

