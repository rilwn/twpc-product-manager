@extends('layouts.guest')
@section('title', 'Sign In')

@section('content')
<div>
    <h1 class="text-2xl font-semibold text-zinc-900 mb-1">Welcome back</h1>
    <p class="text-sm text-zinc-500 mb-8">Sign in to your account to continue</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-zinc-700 mb-1.5">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-3.5 py-2.5 text-sm border rounded-lg outline-none transition-all bg-white
                          {{ $errors->has('email') ? 'border-red-300 ring-2 ring-red-100' : 'border-zinc-200 focus:border-zinc-400 focus:ring-2 focus:ring-zinc-100' }}"
                   placeholder="you@example.com">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-zinc-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required
                   class="w-full px-3.5 py-2.5 text-sm border rounded-lg outline-none transition-all bg-white
                          {{ $errors->has('password') ? 'border-red-300 ring-2 ring-red-100' : 'border-zinc-200 focus:border-zinc-400 focus:ring-2 focus:ring-zinc-100' }}"
                   placeholder="••••••••">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="remember" id="remember"
                   class="w-4 h-4 rounded border-zinc-300 text-zinc-900">
            <label for="remember" class="text-sm text-zinc-600">Keep me signed in</label>
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 bg-zinc-900 text-white text-sm font-medium rounded-lg
                       hover:bg-zinc-800 transition-colors mt-2">
            Sign in
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-zinc-900 hover:underline">Create one</a>
    </p>
</div>
@endsection
