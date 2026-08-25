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

<body class="bg-slate-50 font-sans text-slate-900 antialiased">
<div x-data="{ navigationOpen: false }" class="min-h-screen bg-slate-50">
    @include('layouts.navigation')

    <div class="lg:pl-64">
        @isset($header)
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto max-w-[1600px] px-4 py-4 sm:px-6 sm:py-5 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="py-4 sm:py-6 lg:py-8">
            <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
</body>
</html>
