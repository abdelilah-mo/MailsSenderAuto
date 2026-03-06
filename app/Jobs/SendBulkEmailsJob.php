<?php

namespace App\Jobs;

use App\Mail\InternshipMail;
use App\Models\Recipient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendBulkEmailsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public string $subject,
        public string $messageTemplate,
        public array $attachmentPaths = []
    ) {
    }

    public function handle(): void
    {
        Recipient::query()
            ->orderBy('id')
            ->chunk(100, function ($recipients): void {
                foreach ($recipients as $recipient) {
                    try {
                        Mail::to($recipient->email)->send(new InternshipMail(
                            recipient: $recipient,
                            subject: $this->subject,
                            messageTemplate: $this->messageTemplate,
                            attachmentPaths: $this->attachmentPaths,
                        ));

                        sleep(5);
                    } catch (Throwable $exception) {
                        Log::error('Failed to send email', [
                            'recipient_id' => $recipient->id,
                            'recipient_email' => $recipient->email,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            });
    }
}