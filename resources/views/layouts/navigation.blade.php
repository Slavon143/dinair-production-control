<div class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 lg:hidden">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
        <img src="{{ asset('icons/production-logo.svg') }}" alt="Dinair" class="h-9 w-9 rounded-lg">
        <div>
            <div class="text-sm font-semibold leading-tight text-slate-950">Dinair Production</div>
            <div class="text-xs text-slate-500">Control panel</div>
        </div>
    </a>

    <button type="button"
            @click="navigationOpen = true"
            class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
            aria-label="Open navigation">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>
</div>

<div x-show="navigationOpen"
     x-transition.opacity
     @click="navigationOpen = false"
     class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden"
     style="display: none;"></div>

<aside :class="navigationOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-800 bg-slate-950 text-slate-300 transition-transform duration-200 lg:translate-x-0">
    <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
            <img src="{{ asset('icons/production-logo.svg') }}" alt="Dinair" class="h-10 w-10 rounded-lg">
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold text-white">Dinair Production</div>
                <div class="truncate text-xs text-slate-400">Control panel</div>
            </div>
        </a>

        <button type="button" @click="navigationOpen = false" class="p-1 text-slate-400 lg:hidden" aria-label="Close navigation">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 6l12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 space-y-1 px-3 py-5">
        <div class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Workspace</div>

        <a href="{{ route('dashboard') }}"
           @if(request()->routeIs('dashboard')) aria-current="page" @endif
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 13h6V4H4v9ZM14 20h6v-9h-6v9ZM4 20h6v-3H4v3ZM14 7h6V4h-6v3Z" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('pleat.index') }}"
           @if(request()->routeIs('pleat.*')) aria-current="page" @endif
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('pleat.*') ? 'bg-blue-600 text-white' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 19V5M4 19h16M8 16v-5M12 16V7M16 16V9" />
            </svg>
            Production
        </a>

        <a href="{{ route('settings.index') }}"
           @if(request()->routeIs('settings.*')) aria-current="page" @endif
           class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white' : 'hover:bg-white/5 hover:text-white' }}">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="3" />
                <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 0 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6V21a2 2 0 0 1-4 0v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 0 1-2.8-2.8l.1-.1A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.6-1H3a2 2 0 0 1 0-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 0 1 2.8-2.8l.1.1A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-1.6V3a2 2 0 0 1 4 0v.1a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 0 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1H21a2 2 0 0 1 0 4h-.1a1.7 1.7 0 0 0-1.6 1Z" />
            </svg>
            Settings
        </a>
    </nav>

    <div class="border-t border-white/10 p-3">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-800 text-sm font-semibold text-white">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="truncate text-sm font-medium text-white">{{ Auth::user()->name }}</div>
                <div class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</div>
            </div>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 hover:bg-white/5 hover:text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M10 17l5-5-5-5M15 12H3M15 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4" />
                </svg>
                Log out
            </button>
        </form>
    </div>
</aside>
