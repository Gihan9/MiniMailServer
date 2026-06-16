<footer class="bg-slate-900 text-gray-300 mt-24">

    <div class="max-w-7xl mx-auto px-6 py-12">

        <div class="grid md:grid-cols-3 gap-8">

            <div>

                <x-logo />

                <p class="mt-4 text-sm text-gray-400">

                    Modern Task & Project Management System
                    built using Laravel and Tailwind CSS.

                </p>

            </div>

            <div>

                <h3 class="font-semibold mb-3">
                    Features
                </h3>

                <ul class="space-y-2 text-sm">

                    <li>Mail sent</li>
                    <li>Mail received</li>
                    <li>Mail drafts</li>
                   

                </ul>

            </div>

            <div>

                <h3 class="font-semibold mb-3">
                    Technology
                </h3>

                <ul class="space-y-2 text-sm">

                    <li>Laravel</li>
                    <li>Tailwind CSS</li>
                    <li>MySQL</li>
                    <li>Blade</li>

                </ul>

            </div>

        </div>

        <div class="border-t border-slate-700 mt-10 pt-6 text-center text-sm">

            © {{ date('Y') }} Mail. All rights reserved.

        </div>

    </div>

</footer>