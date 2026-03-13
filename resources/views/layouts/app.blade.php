<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full bg-zinc-50 text-zinc-900 antialiased" style="font-family: 'DM Sans', sans-serif;">

<div class="min-h-full flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-zinc-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                {{-- Logo + Nav Links --}}
                <div class="flex items-center gap-8">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.users.index') : route('products.index') }}"
                       class="flex items-center gap-2.5">
                        <div class="w-7 h-7 bg-zinc-900 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-sm text-zinc-900">ProductManager</span>
                    </a>

                    <div class="hidden sm:flex items-center gap-1">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.users.index') }}"
                               class="px-3 py-1.5 text-sm rounded-md transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-zinc-100 text-zinc-900 font-medium' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                                Users
                            </a>
                            <a href="{{ route('admin.products.index') }}"
                               class="px-3 py-1.5 text-sm rounded-md transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-zinc-100 text-zinc-900 font-medium' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                                All Products
                            </a>
                        @else
                            <a href="{{ route('products.index') }}"
                               class="px-3 py-1.5 text-sm rounded-md transition-colors {{ request()->routeIs('products.*') ? 'bg-zinc-100 text-zinc-900 font-medium' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                                My Products
                            </a>
                        @endif
                    </div>
                </div>

                {{-- User Menu --}}
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-zinc-200 flex items-center justify-center text-xs font-semibold text-zinc-700">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-sm font-medium text-zinc-900 leading-none">{{ auth()->user()->name }}</p>
                            @if(auth()->user()->isAdmin())
                                <p class="text-xs text-amber-600 font-medium mt-0.5">Admin</p>
                            @endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-sm text-zinc-400 hover:text-zinc-900 transition-colors px-2 py-1 rounded hover:bg-zinc-100">
                            Sign out
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success') || session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-4">
        @if(session('success'))
        <div class="flex items-center gap-3 p-3.5 bg-emerald-50 border border-emerald-200 rounded-lg text-sm text-emerald-800">
            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="flex items-center gap-3 p-3.5 bg-red-50 border border-red-200 rounded-lg text-sm text-red-800">
            <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
        @endif
    </div>
    @endif

    {{-- Page Content --}}
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-8">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-zinc-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-xs text-zinc-400">© {{ date('Y') }} ProductManager</p>
        </div>
    </footer>

</div>
</body>
</html>
