<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Production System') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/production-logo.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100">
{{ $slot }}

<div class="fixed bottom-3 left-0 right-0 z-10 px-4 text-center">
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
</body>
</html>
