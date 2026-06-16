@extends('layouts.guest')

@section('content')

<div class="min-h-screen flex">

    <!-- LEFT BRAND PANEL -->
    <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-green-600 to-emerald-700 text-white items-center justify-center p-10">

        <div>
            <h1 class="text-4xl font-bold mb-4">Join Mini Mail </h1>
            <p class="text-green-100 text-lg">
                Create your account and start managing emails efficiently.
            </p>
        </div>

    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="w-full lg:w-1/2 flex items-center justify-center px-6">

        <div class="w-full max-w-md">

            <h2 class="text-2xl font-bold mb-6 text-center">
                Create Account
            </h2>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">

                @csrf

                <div>
                    <label class="text-sm font-medium">Name</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                           required>
                </div>

                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                           required>
                </div>

                <div>
                    <label class="text-sm font-medium">Password</label>
                    <input type="password" name="password"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                           required>
                </div>

                <div>
                    <label class="text-sm font-medium">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                           required>
                </div>

                <button class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-semibold transition">
                    Create Account
                </button>

                <p class="text-center text-sm mt-4">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-green-600 font-medium">
                        Login
                    </a>
                </p>

            </form>

        </div>

    </div>

</div>

@endsection