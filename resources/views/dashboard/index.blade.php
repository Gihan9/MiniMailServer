<x-app-layout>

    <div class="mb-6">
        <h1 class="text-3xl font-bold">
            Dashboard
        </h1>

        <p class="text-gray-500">
            Welcome {{ auth()->user()->name }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white shadow rounded-lg p-6">
            <a href="{{ route('mail.inbox') }}" class="block">
            <h2 class="text-xl font-semibold">
                Inbox
            </h2>
            </a>

            <p class="text-gray-500 mt-2">
                View received emails
            </p>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <a href="{{ route('mail.sent') }}" class="block">
            <h2 class="text-xl font-semibold">
                Sent Items
            </h2>
            </a>

            <p class="text-gray-500 mt-2">
                View sent emails
            </p>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <a href="{{ route('mail.compose') }}" class="block">
            <h2 class="text-xl font-semibold">
                Compose
            </h2>
            </a>
            <p class="text-gray-500 mt-2">
                Send a new email
            </p>
        </div>

    </div>

</x-app-layout>