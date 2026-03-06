<?php

namespace App\Http\Controllers;

use App\Mail\InternshipMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class EmailController extends Controller
{
    public function index(): View
    {
        return view('dashboard');
    }

    public function sendEmails(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'recipients' => ['required', 'array', 'min:1'],
        'recipients.*.name' => ['required', 'string', 'max:255'],
        'recipients.*.email' => ['required', 'email', 'max:255'],
        'recipients.*.company' => ['required', 'string', 'max:255'],
        'subject' => ['required', 'string', 'max:255'],
        'message_template' => ['required', 'string'],
        'attachments' => ['nullable', 'array'],
        'attachments.*' => ['file', 'mimes:pdf,doc,docx,zip', 'max:5120'],
    ]);

    $attachmentPaths = [];

    if ($request->hasFile('attachments')) {

        foreach ($request->file('attachments') as $file) {

            $path = $file->store('uploads');

            $attachmentPaths[] = $path;

        }

    }

    $sentCount = 0;

    foreach ($validated['recipients'] as $recipient) {

        Mail::to($recipient['email'])->send(
            new InternshipMail(
                $recipient['name'],
                $recipient['company'],
                $validated['subject'],
                $validated['message_template'],
                $attachmentPaths
            )
        );

        $sentCount++;
    }

    return redirect()
        ->route('dashboard')
        ->with('success', "{$sentCount} email(s) sent successfully.");
}
}
