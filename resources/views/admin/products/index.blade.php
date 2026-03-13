@extends('layouts.app')
@section('title', 'All Products')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium text-amber-700 bg-amber-100 rounded-full">
                Admin
            </span>
        </div>
        <h1 class="text-xl font-semibold text-zinc-900">All Products</h1>
        <p class="text-sm text-zinc-500 mt-0.5">{{ $products->total() }} total {{ Str::plural('product', $products->total()) }}</p>
    </div>
</div>

@if($products->isEmpty())
    <div class="text-center py-20 border border-dashed border-zinc-300 rounded-xl bg-white">
        <p class="text-sm text-zinc-500">No products have been created yet.</p>
    </div>
@else
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-zinc-100">
                    <th class="text-left px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider">Product</th>
                    <th class="text-left px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider hidden md:table-cell">Owner</th>
                    <th class="text-right px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider">Price</th>
                    <th class="text-right px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @foreach($products as $product)
                <tr class="hover:bg-zinc-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-zinc-100 rounded-lg flex items-center justify-center text-xs font-semibold text-zinc-500 shrink-0">
                                {{ strtoupper(substr($product->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-zinc-900">{{ $product->name }}</p>
                                <p class="text-xs text-zinc-400 mt-0.5">{{ $product->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-zinc-200 flex items-center justify-center text-xs font-semibold text-zinc-600">
                                {{ strtoupper(substr($product->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-xs font-medium text-zinc-700">{{ $product->user->name }}</p>
                                <p class="text-xs text-zinc-400">{{ $product->user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <span class="text-sm font-medium text-zinc-900">${{ number_format($product->price, 2) }}</span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('Delete \'{{ addslashes($product->name) }}\'? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-1.5 text-zinc-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="mt-4">{{ $products->links() }}</div>
    @endif
@endif
@endsection
