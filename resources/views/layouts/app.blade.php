<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-slate-800">
    <a class="fixed left-3 top-3 z-50 -translate-y-24 rounded-lg bg-slate-900 px-4 py-2 text-white transition focus:translate-y-0" href="#main-content">Skip to content</a>
    <div class="flex min-h-screen flex-col">
        <x-navbar />
        <main id="main-content" class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 py-6 sm:px-6 md:py-8 lg:px-8">
            @if(session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700" role="status">
                    <span aria-hidden="true">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @yield('content')
        </main>
        <x-footer />
    </div>
</body>
</html>
