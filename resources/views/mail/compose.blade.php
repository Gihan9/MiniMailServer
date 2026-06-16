<x-app-layout>

<div class="max-w-3xl mx-auto">

    <h1 class="text-3xl font-bold mb-6">
        Compose Mail
    </h1>

    <div class="bg-white rounded-lg shadow p-6">

        <form action="{{ route('mail.store') }}" method="POST">

            @csrf

            <div class="mb-4">

                <label class="block font-medium mb-2">
                    Recipient
                </label>

                <select
                    name="receiver_id"
                    class="w-full border rounded p-2">

                    <option value="">Select User</option>

                    @foreach($users as $user)

                        <option
                            value="{{ $user->id }}"
                            {{ old('receiver_id') == $user->id ? 'selected' : '' }}>

                            {{ $user->name }} ({{ $user->email }})

                        </option>

                    @endforeach

                </select>

                @error('receiver_id')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-4">

                <label class="block font-medium mb-2">
                    Subject
                </label>

                <input
                    type="text"
                    name="subject"
                    value="{{ old('subject') }}"
                    class="w-full border rounded p-2">

                @error('subject')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-6">

                <label class="block font-medium mb-2">
                    Message
                </label>

                <textarea
                    name="body"
                    rows="8"
                    class="w-full border rounded p-2">{{ old('body') }}</textarea>

                @error('body')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror

            </div>
            <div class="mb-4">

    <label class="block font-medium mb-2">
        Attach Files
    </label>

    <input
        type="file"
        name="attachments[]"
        multiple
        class="w-full border rounded p-2"
    >

    @error('attachments')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror

</div>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">

                Send Mail

            </button>

        </form>

    </div>

</div>

</x-app-layout>