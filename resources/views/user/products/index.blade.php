@extends('layouts.app')
@section('title', 'My Products')

@section('content')
<div class="flex items-start justify-between mb-8">
    <div>
        <h1 class="text-xl font-semibold text-zinc-900">My Products</h1>
        <p class="text-sm text-zinc-500 mt-0.5">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</p>
    </div>
    <a href="{{ route('products.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-zinc-900 text-white text-sm font-medium rounded-lg hover:bg-zinc-800 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Add Product
    </a>
</div>

@if($products->isEmpty())
    <div class="text-center py-20 border border-dashed border-zinc-300 rounded-xl bg-white">
        <div class="w-12 h-12 bg-zinc-100 rounded-xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
            </svg>
        </div>
        <h3 class="text-sm font-medium text-zinc-900 mb-1">No products yet</h3>
        <p class="text-sm text-zinc-500 mb-4">Get started by creating your first product.</p>
        <a href="{{ route('products.create') }}" class="text-sm font-medium text-zinc-900 hover:underline">
            Create a product →
        </a>
    </div>
@else
    <div class="bg-white rounded-xl border border-zinc-200 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-zinc-100">
                    <th class="text-left px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider">Product</th>
                    <th class="text-left px-5 py-3.5 text-xs font-medium text-zinc-500 uppercase tracking-wider hidden md:table-cell">Description</th>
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
                        <p class="text-sm text-zinc-500 truncate max-w-xs">{{ $product->description }}</p>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <span class="text-sm font-medium text-zinc-900">${{ number_format($product->price, 2) }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('products.edit', $product) }}"
                               class="p-1.5 text-zinc-400 hover:text-zinc-900 hover:bg-zinc-100 rounded-md transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}"
                                  onsubmit="return confirm('Delete this product? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="p-1.5 text-zinc-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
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
