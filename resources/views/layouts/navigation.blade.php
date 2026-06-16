@if(auth()->user()->role === 'admin')
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
    Dashboard
</x-nav-link>

<x-nav-link :href="route('mail.inbox')" :active="request()->routeIs('mail.inbox')">
    Inbox
</x-nav-link>

<x-nav-link :href="route('mail.sent')" :active="request()->routeIs('mail.sent')">
    Sent Items
</x-nav-link>

<x-nav-link :href="route('mail.compose')" :active="request()->routeIs('mail.compose')">
    Compose
</x-nav-link>

@else
    <x-nav-link href="{{ route('dashboard') }}">
        My Dashboard
    </x-nav-link>

@endif