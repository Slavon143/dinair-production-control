<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Production System') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/production-logo.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-900">
<div class="flex min-h-screen flex-col bg-slate-100">

    @include('layouts.navigation')

    @isset($header)
        <header class="border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8 lg:py-6">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="flex-1 py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white px-4 py-4 text-center">
        <p class="text-xs font-semibold text-slate-500">
            Production System · Developed by
            <a href="https://codecrafters.nu/"
               target="_blank"
               rel="noopener noreferrer"
               class="font-black text-slate-900 hover:text-blue-700">
                CodeCrafters
            </a>
        </p>
    </footer>

</div>
</body>
</html>
