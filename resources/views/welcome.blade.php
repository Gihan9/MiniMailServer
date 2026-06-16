@extends('layouts.guest')

@section('content')

<section class="bg-gradient-to-r from-blue-700 to-indigo-700">

    <div class="max-w-7xl mx-auto px-6 py-28">

        <div class="grid lg:grid-cols-2 gap-12 items-center">

            <div>

                <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm">
                    Mini Gmail System
                </span>

                <h1 class="text-5xl font-bold text-white mt-6 leading-tight">
                    sent <br>
                    receive <br>
                    Deliver Faster
                </h1>

                <p class="mt-8 text-blue-100 text-lg">
                    Mini Gmail is a modern email management system
                    that helps users organize their emails, assign labels,
                    monitor correspondence, and improve communication.
                </p>

                <div class="mt-10 flex gap-4">

                    @guest
                        <a href="{{ route('register') }}"
                           class="bg-white text-blue-700 px-6 py-3 rounded-lg font-semibold">
                            Get Started
                        </a>

                        <a href="{{ route('login') }}"
                           class="border border-white text-white px-6 py-3 rounded-lg">
                            Login
                        </a>
                    @else
                        @if(auth()->user())
                        
                            <a href="{{ route('dashboard') }}"
                               class="bg-white text-blue-700 px-6 py-3 rounded-lg">
                                My Dashboard
                            </a>
                        @endif
                    @endguest

                </div>

            </div>

        </div>

    </div>

</section>

@endsection