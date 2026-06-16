@extends('layouts.guest')

@section('content')

<div class="min-h-screen flex">

    <!-- LEFT BRAND PANEL -->
    <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-blue-600 to-indigo-700 text-white items-center justify-center p-10">

        <div>
            <h1 class="text-4xl font-bold mb-4">Mini Mail</h1>
            <p class="text-blue-100 text-lg">
                Manage your emails efficiently.
            </p>
        </div>

    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="w-full lg:w-1/2 flex items-center justify-center px-6">

        <div class="w-full max-w-md">

            <h2 class="text-2xl font-bold mb-6 text-center">
                Welcome back
            </h2>

            @if (session('status'))
                <div class="mb-4 text-green-600 text-sm text-center">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">

                @csrf

                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                           required autofocus>
                </div>

                <div>
                    <label class="text-sm font-medium">Password</label>
                    <input type="password" name="password"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>
                </div>

                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition">
                    Login
                </button>

                <p class="text-center text-sm mt-4">
                    Don’t have an account?
                    <a href="{{ route('register') }}" class="text-blue-600 font-medium">
                        Register
                    </a>
                </p>

            </form>

        </div>

    </div>

</div>

@endsection