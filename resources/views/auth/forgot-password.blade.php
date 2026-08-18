<x-guest-layout>
    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center justify-center gap-3">
                <img src="{{ asset('icons/production-logo.svg') }}" alt="Dinair" class="h-11 w-11 rounded-xl">
                <div>
                    <div class="text-base font-semibold leading-tight text-slate-950">Dinair Production</div>
                    <div class="text-xs text-slate-500">Control panel</div>
                </div>
            </div>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-950">Reset password</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">Enter your email address and we’ll send you a password reset link.</p>

                <x-auth-session-status class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="mt-2 block w-full rounded-lg border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        Send reset link
                    </button>
                </form>

                <a href="{{ route('login') }}" class="mt-5 inline-flex text-sm font-medium text-blue-600 hover:text-blue-700">← Back to sign in</a>
            </section>
        </div>
    </main>
</x-guest-layout>
