<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartMailer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 py-10">
<div class="mx-auto w-full max-w-5xl px-4">
    <div class="rounded-xl bg-white p-6 shadow">
        <h1 class="text-2xl font-bold text-slate-900">SmartMailer Dashboard</h1>

        @if (session('success'))
            <div class="mt-4 rounded-md border border-green-300 bg-green-50 p-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4 rounded-md border border-red-300 bg-red-50 p-3 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-md border border-red-300 bg-red-50 p-3 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('send.emails') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf

            <div class="rounded-lg border border-slate-200 p-4">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-slate-800">Recipients</h2>
                    <button type="button" id="add-recipient" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                        Add Recipient
                    </button>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[700px] table-auto border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-left text-sm text-slate-600">
                                <th class="py-2 pr-3">Name</th>
                                <th class="py-2 pr-3">Email</th>
                                <th class="py-2 pr-3">Company</th>
                                <th class="py-2 pr-3">Action</th>
                            </tr>
                        </thead>
                        <tbody id="recipients-body" class="text-sm"></tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 p-4 space-y-4">
                <h2 class="text-lg font-semibold text-slate-800">Email Content</h2>

                <div>
                    <label for="subject" class="mb-1 block text-sm font-medium text-slate-700">Subject</label>
                    <input id="subject"
                           name="subject"
                           type="text"
                           required
                           value="{{ old('subject', 'Internship Request - April') }}"
                           class="block w-full rounded-md border border-slate-300 p-2 text-sm" />
                </div>

                <div>
                    <label for="message_template" class="mb-1 block text-sm font-medium text-slate-700">Message template</label>
                    <textarea id="message_template"
                              name="message_template"
                              rows="10"
                              required
                              class="block w-full rounded-md border border-slate-300 p-2 text-sm">@if(old('message_template')){{ old('message_template') }}@else Hello @{{name}},

I hope you are doing well.

I am contacting you to ask if there is an internship opportunity at @{{company}} starting in April.

Best regards
Ayman @endif</textarea>
                </div>

                <div>
                    <label for="attachments" class="mb-1 block text-sm font-medium text-slate-700">
                        Attachments (PDF, DOC, DOCX, ZIP | max 5MB each, 25MB total)
                    </label>
                    <input id="attachments"
                           name="attachments[]"
                           type="file"
                           multiple
                           accept=".pdf,.doc,.docx,.zip"
                           class="block w-full rounded-md border border-slate-300 p-2 text-sm" />
                </div>
            </div>

            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white">
                Send Emails
            </button>
        </form>
    </div>
</div>

<script>
    const recipientsBody = document.getElementById('recipients-body');
    const addRecipientButton = document.getElementById('add-recipient');

const initialRecipients = @json(old('recipients') ?? [['name' => '', 'email' => '', 'company' => '']]);
    function normalizeRecipients(items) {
        if (!Array.isArray(items) || items.length === 0) {
            return [{ name: '', email: '', company: '' }];
        }

        return items.map((item) => ({
            name: item?.name ?? '',
            email: item?.email ?? '',
            company: item?.company ?? '',
        }));
    }

    function rowTemplate(index, recipient) {
        return `
            <tr class="border-b border-slate-100 align-top">
                <td class="py-2 pr-3">
                    <input type="text"
                           name="recipients[${index}][name]"
                           value="${recipient.name}"
                           required
                           class="w-full rounded-md border border-slate-300 p-2" />
                </td>
                <td class="py-2 pr-3">
                    <input type="email"
                           name="recipients[${index}][email]"
                           value="${recipient.email}"
                           required
                           class="w-full rounded-md border border-slate-300 p-2" />
                </td>
                <td class="py-2 pr-3">
                    <input type="text"
                           name="recipients[${index}][company]"
                           value="${recipient.company}"
                           required
                           class="w-full rounded-md border border-slate-300 p-2" />
                </td>
                <td class="py-2 pr-3">
                    <button type="button"
                            class="remove-recipient rounded-md bg-red-100 px-3 py-2 text-xs font-semibold text-red-700">
                        Remove
                    </button>
                </td>
            </tr>
        `;
    }

    function renderRows(items) {
        const recipients = normalizeRecipients(items);
        recipientsBody.innerHTML = recipients.map((recipient, index) => rowTemplate(index, recipient)).join('');

        if (recipients.length === 1) {
            const removeButton = recipientsBody.querySelector('.remove-recipient');
            if (removeButton) {
                removeButton.disabled = true;
                removeButton.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }
    }

    function getCurrentRecipients() {
        return Array.from(recipientsBody.querySelectorAll('tr')).map((row) => ({
            name: row.querySelector('input[name*="[name]"]')?.value ?? '',
            email: row.querySelector('input[name*="[email]"]')?.value ?? '',
            company: row.querySelector('input[name*="[company]"]')?.value ?? '',
        }));
    }

    addRecipientButton.addEventListener('click', () => {
        const recipients = getCurrentRecipients();
        recipients.push({ name: '', email: '', company: '' });
        renderRows(recipients);
    });

    recipientsBody.addEventListener('click', (event) => {
        const button = event.target.closest('.remove-recipient');
        if (!button) {
            return;
        }

        const row = button.closest('tr');
        if (!row) {
            return;
        }

        row.remove();

        const recipients = getCurrentRecipients();
        renderRows(recipients);
    });

    renderRows(initialRecipients);
</script>
</body>
</html>
