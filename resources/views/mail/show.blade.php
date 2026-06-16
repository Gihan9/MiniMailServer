<x-app-layout>

<div class="max-w-4xl mx-auto">

    <div class="bg-white shadow rounded-lg p-6">

        <h1 class="text-2xl font-bold mb-4">
            {{ $mail->subject }}
        </h1>

        <div class="text-sm text-gray-500 mb-4">
            From: {{ $mail->sender->name }} <br>
            To: {{ $mail->receiver?->name ?? $mail->external_email }} <br>
            Date: {{ $mail->created_at->format('Y-m-d H:i') }}
        </div>

        <hr class="my-4">

        <div class="whitespace-pre-line">
            {{ $mail->body }}
        </div>

    </div>

</div>


</x-app-layout>