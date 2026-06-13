<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dinair Production Control
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    Dashboard
                </h1>

                <p class="mt-2 text-gray-600">
                    Production management, material usage and waste tracking.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ route('settings.index') }}"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <div class="text-4xl mb-3">⚙️</div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Settings
                    </h3>

                    <p class="mt-2 text-gray-600">
                        Manage materials, roll widths, pleat steps and margin.
                    </p>
                </a>
                <a href="{{ route('pleat.index') }}"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-md transition">

                    <div class="text-4xl mb-3">
                        📊
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Pleat Production
                    </h3>

                    <p class="mt-2 text-gray-600">
                        Calculate material usage, waste and daily production.
                    </p>
                </a>

                <a href="#"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-md transition">

                    <div class="text-4xl mb-3">
                        📦
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Materials
                    </h3>

                    <p class="mt-2 text-gray-600">
                        Manage F5, F7 and other production materials.
                    </p>
                </a>

                <a href="#"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-md transition">

                    <div class="text-4xl mb-3">
                        📈
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Reports
                    </h3>

                    <p class="mt-2 text-gray-600">
                        Daily, weekly and monthly production reports.
                    </p>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
