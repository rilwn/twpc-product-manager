@extends('layouts.guest')
@section('title', 'Create Account')

@section('content')
<div>
    <h1 class="text-2xl font-semibold text-zinc-900 mb-1">Create an account</h1>
    <p class="text-sm text-zinc-500 mb-8">Start managing your products today</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-zinc-700 mb-1.5">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full px-3.5 py-2.5 text-sm border rounded-lg outline-none transition-all bg-white
                          {{ $errors->has('name') ? 'border-red-300 ring-2 ring-red-100' : 'border-zinc-200 focus:border-zinc-400 focus:ring-2 focus:ring-zinc-100' }}"
                   placeholder="Jane Doe">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-zinc-700 mb-1.5">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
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
                   placeholder="At least 8 characters">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-zinc-700 mb-1.5">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="w-full px-3.5 py-2.5 text-sm border rounded-lg outline-none transition-all bg-white
                          border-zinc-200 focus:border-zinc-400 focus:ring-2 focus:ring-zinc-100"
                   placeholder="••••••••">
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 bg-zinc-900 text-white text-sm font-medium rounded-lg
                       hover:bg-zinc-800 transition-colors mt-2">
            Create account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-zinc-900 hover:underline">Sign in</a>
    </p>
</div>
@endsection
