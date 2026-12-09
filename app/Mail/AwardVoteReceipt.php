<?php

namespace App\Mail;

use App\Models\AwardVote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Receipt for paid award votes. Sent synchronously from the payment callback,
 * because the site has no queue worker running in production.
 */
class AwardVoteReceipt extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AwardVote $vote) {}

    public function envelope(): Envelope
    {
        $nominee = $this->vote->nominee;
        $ref     = $this->vote->vote_ref;

        return new Envelope(
            subject: 'Your vote for ' . ($nominee?->name ?? 'the awards') . ' is counted [' . $ref . ']',
        );
    }

    public function content(): Content
    {
        $vote     = $this->vote;
        $nominee  = $vote->nominee;
        $category = $vote->category;
        $event    = $category?->event;

        return new Content(
            view: 'emails.award-vote-receipt',
            with: [
                'vote'      => $vote,
                'nominee'   => $nominee,
                'category'  => $category,
                'event'     => $event,
                'resultsUrl' => $event && $category
                    ? route('awards.category', ['event' => $event->slug, 'category' => $category->slug])
                    : url('/awards'),
            ],
        );
    }
}
