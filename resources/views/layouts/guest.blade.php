<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full bg-zinc-50 antialiased" style="font-family: 'DM Sans', sans-serif;">

<div class="min-h-full flex">
    {{-- Left Panel --}}
    <div class="hidden lg:flex lg:w-1/2 bg-zinc-900 flex-col justify-between p-12 relative overflow-hidden">
        <div class="absolute inset-0 opacity-5">
            <div class="absolute top-0 right-0 w-96 h-96 border border-white rounded-full translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 border border-white rounded-full -translate-x-1/2 translate-y-1/2"></div>
        </div>
        <div class="relative z-10 flex items-center gap-2.5">
            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-zinc-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
            </div>
            <span class="font-semibold text-white">ProductManager</span>
        </div>
        <div class="relative z-10">
            <h2 class="text-4xl font-light text-white leading-tight mb-4">
                Manage your products<br><span class="text-zinc-400">with clarity.</span>
            </h2>
            <p class="text-zinc-500 text-sm leading-relaxed max-w-sm">
                A clean platform for teams to organize and manage products efficiently.
            </p>
        </div>
        <div class="relative z-10 flex gap-6">
            <div>
                <p class="text-2xl font-light text-white">100%</p>
                <p class="text-xs text-zinc-500 mt-0.5">Ownership control</p>
            </div>
            <div class="w-px bg-zinc-800"></div>
            <div>
                <p class="text-2xl font-light text-white">Secure</p>
                <p class="text-xs text-zinc-500 mt-0.5">Role-based access</p>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="flex-1 flex items-center justify-center px-8 py-12">
        <div class="w-full max-w-sm">
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>
