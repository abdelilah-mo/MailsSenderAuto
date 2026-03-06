<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InternshipMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $personalizedMessage;

    public function __construct(
        public string $name,
        public string $company,
        public string $emailSubject,
        public string $messageTemplate,
        public array $attachmentPaths = []
    ) {
        $this->personalizedMessage = str_replace(
            ['{{name}}', '{{company}}'],
            [$this->name, $this->company],
            $this->messageTemplate
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.internship',
            with: [
                'name' => $this->name,
                'personalizedMessage' => $this->personalizedMessage,
            ],
        );
    }

    public function attachments(): array
{
    $attachments = [];

    foreach ($this->attachmentPaths as $path) {

        $absolutePath = storage_path('app/' . $path);

        if (file_exists($absolutePath)) {

            $attachments[] = Attachment::fromPath($absolutePath);

        }
    }

    return $attachments;
}
}
