<x-guest-layout>
    <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-6xl items-center justify-center">
            <div class="grid w-full overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl lg:grid-cols-2">

                <div class="hidden bg-slate-950 p-10 text-white lg:flex lg:flex-col lg:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <img
                                src="{{ asset('icons/production-logo.svg') }}"
                                alt="Production System"
                                class="h-12 w-12 rounded-2xl shadow-sm"
                            >

                            <div>
                                <div class="text-lg font-black leading-tight">
                                    Production System
                                </div>

                                <div class="text-sm font-semibold text-slate-400">
                                    Material control panel
                                </div>
                            </div>
                        </div>

                        <div class="mt-16">
                            <div class="inline-flex rounded-full border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-widest text-slate-300">
                                Factory operations
                            </div>

                            <h1 class="mt-6 max-w-md text-4xl font-black tracking-tight">
                                Control production data with accuracy.
                            </h1>

                            <p class="mt-4 max-w-md text-sm leading-6 text-slate-300">
                                Track material usage, roll consumption, useful area and production waste from one internal control panel.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                            <div class="text-xs font-bold uppercase text-slate-400">
                                Module
                            </div>
                            <div class="mt-1 text-sm font-black">
                                Pleat
                            </div>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                            <div class="text-xs font-bold uppercase text-slate-400">
                                Focus
                            </div>
                            <div class="mt-1 text-sm font-black">
                                Waste
                            </div>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                            <div class="text-xs font-bold uppercase text-slate-400">
                                Access
                            </div>
                            <div class="mt-1 text-sm font-black">
                                Internal
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-5 sm:p-8 lg:p-10">
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <img
                            src="{{ asset('icons/production-logo.svg') }}"
                            alt="Production System"
                            class="h-11 w-11 rounded-2xl shadow-sm"
                        >

                        <div>
                            <div class="text-base font-black leading-tight text-slate-950">
                                Production System
                            </div>

                            <div class="text-xs font-semibold text-slate-500">
                                Material control panel
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-black uppercase tracking-widest text-slate-400">
                            Secure access
                        </div>

                        <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                            Sign in
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Enter your credentials to access the production control panel.
                        </p>
                    </div>

                    <x-auth-session-status class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-black text-slate-700">
                                Email address
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="operator@example.com"
                                class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-950 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-black text-slate-700">
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-950 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <label for="remember_me" class="inline-flex items-center">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500"
                                >

                                <span class="ms-2 text-sm font-semibold text-slate-600">
                                    Remember me
                                </span>
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-sm font-bold text-blue-700 hover:text-blue-900"
                                   href="{{ route('password.request') }}">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-slate-950 px-5 py-3 text-sm font-black uppercase tracking-wide text-white shadow-lg transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/30">
                            Log in
                        </button>
                    </form>

                    <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-black uppercase tracking-wide text-slate-400">
                            Access notice
                        </div>

                        <p class="mt-1 text-sm font-medium leading-6 text-slate-600">
                            This system is intended for authorized production users only.
                        </p>
                    </div>

                    <div class="mt-6 border-t border-slate-200 pt-5 text-center sm:text-left">
                        <p class="text-xs font-semibold text-slate-500">
                            Developed by
                            <a href="https://codecrafters.nu/"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="font-black text-slate-900 hover:text-blue-700">
                                CodeCrafters
                            </a>
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>
</x-guest-layout>
