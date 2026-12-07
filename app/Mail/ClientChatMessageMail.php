<?php

namespace App\Mail;

use App\Models\ChatMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClientChatMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public ChatMessage $chatMessage) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = trim((string) ($this->chatMessage->subject ?: 'New Client Chat Message'));

        return new Envelope(
            subject: "[Goldendoodle Rehoming] {$subject}",
            replyTo: [
                new Address($this->chatMessage->sender_email, $this->chatMessage->sender_name),
            ],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.client-chat-message',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
