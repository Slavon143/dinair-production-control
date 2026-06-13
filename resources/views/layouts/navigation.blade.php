<nav x-data="{ open: false }" class="border-b border-slate-800 bg-slate-950 text-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            <div class="flex min-w-0 items-center">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                    <img
                        src="{{ asset('icons/production-logo.svg') }}"
                        alt="Production System"
                        class="h-10 w-10 shrink-0 rounded-xl shadow-sm"
                    >

                    <div class="min-w-0">
                        <div class="truncate text-sm font-black leading-tight text-white">
                            Production System
                        </div>

                        <div class="truncate text-xs font-semibold text-slate-400">
                            Material control
                        </div>
                    </div>
                </a>

                <div class="hidden items-center gap-2 sm:ms-8 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg px-3 py-2 text-sm font-bold transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('pleat.index') }}"
                       class="rounded-lg px-3 py-2 text-sm font-bold transition {{ request()->routeIs('pleat.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        Calculator
                    </a>

                    <a href="{{ route('settings.index') }}"
                       class="rounded-lg px-3 py-2 text-sm font-bold transition {{ request()->routeIs('settings.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        Settings
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-bold text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div class="max-w-40 truncate text-left">
                                {{ Auth::user()->name }}
                            </div>

                            <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Log out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center sm:hidden">
                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center rounded-xl border border-white/10 bg-white/5 p-2 text-slate-300 transition hover:bg-white/10 hover:text-white focus:outline-none"
                    aria-label="Toggle navigation"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path
                            :class="{'hidden': open, 'inline-flex': ! open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{'hidden': ! open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/10 bg-slate-950 sm:hidden">
        <div class="space-y-1 px-4 py-3">
            <a href="{{ route('dashboard') }}"
               class="block rounded-xl px-3 py-2 text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                Dashboard
            </a>

            <a href="{{ route('pleat.index') }}"
               class="block rounded-xl px-3 py-2 text-sm font-bold {{ request()->routeIs('pleat.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                Calculator
            </a>

            <a href="{{ route('settings.index') }}"
               class="block rounded-xl px-3 py-2 text-sm font-bold {{ request()->routeIs('settings.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                Settings
            </a>
        </div>

        <div class="border-t border-white/10 px-4 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-black text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <div class="truncate text-sm font-black text-white">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="truncate text-xs font-semibold text-slate-400">
                        {{ Auth::user()->email }}
                    </div>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2">
                <a href="{{ route('profile.edit') }}"
                   class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-center text-sm font-bold text-slate-300 hover:bg-white/10 hover:text-white">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-xl border border-red-500/30 bg-red-500/10 px-3 py-2 text-center text-sm font-bold text-red-300 hover:bg-red-500/20">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
