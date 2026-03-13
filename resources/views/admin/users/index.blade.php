@extends('layouts.app')
@section('title', 'User Management')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium text-amber-700 bg-amber-100 rounded-full">
                Admin
            </span>
        </div>
        <h1 class="text-xl font-semibold text-zinc-900">User Management</h1>
        <p class="text-sm text-zinc-500 mt-0.5">{{ $users->total() }} registered {{ Str::plural('user', $users->total()) }}</p>
    </div>
</div>

@if($users->isEmpty())
    <div class="text-center py-20 border border-dashed border-zinc-300 rounded-xl bg-white">
        <p class="text-sm text-zinc-500">No users registered yet.</p>
    </div>
@else
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-zinc-100">
                    <th class="text-left px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider">User</th>
                    <th class="text-center px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider hidden sm:table-cell">Products</th>
                    <th class="text-center px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @foreach($users as $user)
                <tr class="hover:bg-zinc-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-zinc-200 flex items-center justify-center text-xs font-semibold text-zinc-600 shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-zinc-900">{{ $user->name }}</p>
                                <p class="text-xs text-zinc-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-center hidden sm:table-cell">
                        <span class="text-sm font-medium text-zinc-700">{{ $user->products_count }}</span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        @if($user->isBlocked())
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium text-red-700 bg-red-100 rounded-full">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                Blocked
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium text-emerald-700 bg-emerald-100 rounded-full">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                Active
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-right">
                        @if($user->isBlocked())
                            <form method="POST" action="{{ route('admin.users.unblock', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="text-xs font-medium text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-md transition-colors">
                                    Unblock
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.block', $user) }}"
                                  onsubmit="return confirm('Block {{ addslashes($user->name) }}? They will not be able to log in.')">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-md transition-colors">
                                    Block
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="mt-4">{{ $users->links() }}</div>
    @endif
@endif
@endsection
