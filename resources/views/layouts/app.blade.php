<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

<div x-data="{ open: false }" class="flex min-h-screen">

    <!-- MOBILE OVERLAY -->
    <div x-show="open"
         class="fixed inset-0 bg-black bg-opacity-40 z-40 md:hidden"
         @click="open = false"></div>

    <!-- SIDEBAR -->
    <aside
        :class="open ? 'translate-x-0' : '-translate-x-full'"
        class="fixed md:static z-50 md:translate-x-0 transform transition-transform duration-200
               w-64 bg-white border-r shadow-sm flex flex-col h-full">

        <!-- LOGO -->
        <div class="p-6 text-2xl font-bold border-b text-blue-600 flex justify-between items-center">
            Mail

            <!-- CLOSE BTN -->
            <button class="md:hidden text-gray-600" @click="open = false">
                ✕
            </button>
        </div>

        <!-- NAV -->
        <nav class="p-4 space-y-2 flex-1 overflow-y-auto">

            @if(auth()->user())

                <a href="/dashboard"
                   class="flex items-center gap-2 p-3 rounded-lg hover:bg-blue-50">
                    🏠 My Dashboard
                </a>

             
            @endif

        </nav>

        <!-- BOTTOM USER (FIXED) -->
        <div class="mt-auto p-4 border-t bg-gray-50">

            <div class="text-xs text-gray-500">
                Logged in as
            </div>

            <div class="font-semibold text-sm">
                {{ auth()->user()->name }}
            </div>

        </div>

    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col w-full">

        <!-- TOPBAR -->
        <header class="bg-white border-b shadow-sm px-4 md:px-6 py-4 flex justify-between items-center">

            <!-- HAMBURGER -->
            <button class="md:hidden text-2xl" @click="open = true">
                ☰
            </button>

            <div>
                <h1 class="text-lg md:text-xl font-semibold text-gray-700">
                    Dashboard
                </h1>
                <p class="text-xs md:text-sm text-gray-400">
                    Welcome back 👋
                </p>
            </div>

            <div class="flex items-center gap-3 md:gap-4">

                <!-- USER BADGE -->
                <div class="flex items-center gap-2 bg-gray-100 px-2 md:px-3 py-1 rounded-full">

                    <div class="w-7 h-7 md:w-8 md:h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                    </div>

                    <span class="text-xs md:text-sm font-medium hidden sm:block">
                        {{ auth()->user()->name }}
                    </span>

                </div>

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-xs md:text-sm text-red-500">
                        Logout
                    </button>
                </form>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="p-4 md:p-6 w-full">
            {{ $slot }}
        </main>

    </div>

</div>

<!-- Alpine.js -->
<script src="//unpkg.com/alpinejs" defer></script>

</body>
</html>