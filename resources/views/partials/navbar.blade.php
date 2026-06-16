<nav class="bg-white border-b sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-20">

            <a href="/">
                <x-logo />
            </a>

            <div class="hidden md:flex items-center gap-8">

                <a href="#features"
                   class="text-gray-600 hover:text-blue-600">
                    Features
                </a>

                <a href="#technology"
                   class="text-gray-600 hover:text-blue-600">
                    Technology
                </a>

                <a href="#about"
                   class="text-gray-600 hover:text-blue-600">
                    About
                </a>

            </div>

            <div class="flex items-center gap-3">

                @guest

                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded hover:bg-gray-100">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Get Started
                    </a>

                @else

                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}"
                           class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                            Dashboard
                        </a>

                    @else

                        <a href="{{ route('dashboard') }}"
                           class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                            My Dashboard
                        </a>

                    @endif

                @endguest

            </div>

        </div>

    </div>

</nav>