<x-app-layout>

<div class="mb-6">
    <h1 class="text-3xl font-bold">Inbox</h1>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">From</th>
                <th class="p-3 text-left">Subject</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3"></th>
            </tr>
        </thead>

        <tbody>

        @forelse($mails as $mail)

            <tr class="border-b {{ $mail->status === 'unread' ? 'bg-blue-50' : '' }}">

                <td class="p-3">
                    {{ $mail->sender->name }}
                </td>

                <td class="p-3">
                    {{ $mail->subject }}
                </td>

                <td class="p-3">
                    {{ ucfirst($mail->status) }}
                </td>

                <td class="p-3">
                    {{ $mail->created_at->format('Y-m-d H:i') }}
                </td>

                <td class="p-3">
                    <a href="{{ route('mail.show', $mail->id) }}"
                       class="text-blue-600 hover:underline">

                        View
                    </a>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5" class="p-4 text-center text-gray-500">
                    No mails found
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</x-app-layout>