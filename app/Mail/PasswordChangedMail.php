<?php

namespace App\Mail;

use App\Models\User\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Carbon $changedAt;
    public ?string $ipAddress;
    public bool $byAdmin;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, ?Carbon $changedAt = null, ?string $ipAddress = null, bool $byAdmin = false)
    {
        $this->user = $user;
        $this->changedAt = $changedAt ?? now();
        $this->ipAddress = $ipAddress;
        $this->byAdmin = $byAdmin;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan Perubahan Kata Sandi - Pojok UMKM Wonogiri',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.password_changed',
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
