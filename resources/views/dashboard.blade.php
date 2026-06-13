<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500">
                    Production Control
                </div>

                <h2 class="text-2xl font-black text-slate-950">
                    Dashboard
                </h2>
            </div>

            <div class="rounded-lg bg-slate-100 px-3 py-2 text-sm font-bold text-slate-600">
                Dinair Production Control
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        <section class="overflow-hidden rounded-2xl bg-slate-950 shadow-xl sm:rounded-3xl">
            <div class="grid gap-6 p-5 sm:p-8 lg:grid-cols-[1fr_auto] lg:items-center">
                <div>
                    <div class="inline-flex rounded-full border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-slate-300">
                        Internal production system
                    </div>

                    <h1 class="mt-5 text-2xl font-black tracking-tight text-white sm:text-4xl">
                        Dinair Production Control
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-6 text-slate-300 sm:text-base">
                        Manage production settings, calculate material usage, track roll consumption and monitor production waste.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase text-slate-400">
                            Module
                        </div>
                        <div class="mt-1 text-sm font-black text-white">
                            Pleat
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase text-slate-400">
                            Focus
                        </div>
                        <div class="mt-1 text-sm font-black text-white">
                            Waste
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase text-slate-400">
                            Access
                        </div>
                        <div class="mt-1 text-sm font-black text-white">
                            Internal
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-bold uppercase text-slate-400">
                            Status
                        </div>
                        <div class="mt-1 text-sm font-black text-white">
                            Active
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <a href="{{ route('pleat.index') }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-lg">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19V5" />
                            <path d="M4 19H20" />
                            <path d="M8 16V11" />
                            <path d="M12 16V7" />
                            <path d="M16 16V9" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-black text-blue-700">
                        Main
                    </span>
                </div>

                <h3 class="mt-5 text-lg font-black text-slate-950">
                    Pleat Production
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Calculate roll length, material usage, useful area and waste for daily production.
                </p>

                <div class="mt-5 text-sm font-black text-blue-700 group-hover:text-blue-900">
                    Open calculator →
                </div>
            </a>

            <a href="{{ route('settings.index') }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-lg">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-800">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 15.5A3.5 3.5 0 1 0 12 8a3.5 3.5 0 0 0 0 7.5Z" />
                            <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 0 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6V21a2 2 0 0 1-4 0v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 0 1-2.8-2.8l.1-.1A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.6-1H3a2 2 0 0 1 0-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 0 1 2.8-2.8l.1.1A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-1.6V3a2 2 0 0 1 4 0v.1a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 0 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1H21a2 2 0 0 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-black text-slate-600">
                        Config
                    </span>
                </div>

                <h3 class="mt-5 text-lg font-black text-slate-950">
                    Settings
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Manage materials, roll widths, pleat settings and calculation margin.
                </p>

                <div class="mt-5 text-sm font-black text-slate-700 group-hover:text-slate-950">
                    Open settings →
                </div>
            </a>

            <a href="{{ route('settings.index') }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.7Z" />
                            <path d="M3.3 7L12 12l8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-black text-emerald-700">
                        Data
                    </span>
                </div>

                <h3 class="mt-5 text-lg font-black text-slate-950">
                    Materials
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Maintain F5, F7 and other material types used in production calculations.
                </p>

                <div class="mt-5 text-sm font-black text-emerald-700 group-hover:text-emerald-900">
                    Manage materials →
                </div>
            </a>

            <a href="#"
               class="group rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-5 shadow-sm transition hover:border-slate-400 hover:bg-white">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-slate-500">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19V5" />
                            <path d="M4 19H20" />
                            <path d="M8 15l3-3 3 2 5-6" />
                        </svg>
                    </div>

                    <span class="rounded-full bg-white px-2.5 py-1 text-xs font-black text-slate-500">
                        Soon
                    </span>
                </div>

                <h3 class="mt-5 text-lg font-black text-slate-700">
                    Reports
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Daily, weekly and monthly reports for material usage and production waste.
                </p>

                <div class="mt-5 text-sm font-black text-slate-500">
                    Coming soon
                </div>
            </a>

        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-black text-slate-950">
                        Developed by CodeCrafters
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Custom Laravel production control system for material usage and waste tracking.
                    </p>
                </div>

                <a href="https://codecrafters.nu/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex justify-center rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-blue-700">
                    Visit CodeCrafters
                </a>
            </div>
        </section>

    </div>
</x-app-layout>
