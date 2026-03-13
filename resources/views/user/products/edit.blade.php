@extends('layouts.app')
@section('title', 'Edit Product')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('products.index') }}"
           class="p-1.5 text-zinc-400 hover:text-zinc-900 hover:bg-zinc-100 rounded-md transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-xl font-semibold text-zinc-900">Edit Product</h1>
            <p class="text-sm text-zinc-500 mt-0.5">Updating "{{ $product->name }}"</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-zinc-200 p-6">
        <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-zinc-700 mb-1.5">Product name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-3.5 py-2.5 text-sm border rounded-lg outline-none
                              {{ $errors->has('name') ? 'border-red-300' : 'border-zinc-200' }}"
                       placeholder="e.g. Wireless Headphones">
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-zinc-700 mb-1.5">Description</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-3.5 py-2.5 text-sm border rounded-lg outline-none resize-none
                                 {{ $errors->has('description') ? 'border-red-300' : 'border-zinc-200' }}"
                          placeholder="Describe your product...">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-zinc-700 mb-1.5">Price (USD)</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-zinc-400">$</span>
                    <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                           class="w-full pl-8 pr-3.5 py-2.5 text-sm border rounded-lg outline-none
                                  {{ $errors->has('price') ? 'border-red-300' : 'border-zinc-200' }}"
                           placeholder="0.00">
                </div>
                @error('price')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-zinc-100">
                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="px-5 py-2.5 bg-zinc-900 text-white text-sm font-medium rounded-lg hover:bg-zinc-800 transition-colors">
                        Save Changes
                    </button>
                    <a href="{{ route('products.index') }}"
                       class="px-5 py-2.5 text-sm text-zinc-600 hover:text-zinc-900 font-medium">
                        Cancel
                    </a>
                </div>
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-zinc-100 flex justify-end">
            <form method="POST" action="{{ route('products.destroy', $product) }}"
                  onsubmit="return confirm('Delete this product? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">
                    Delete product
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
