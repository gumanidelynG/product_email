@extends('layouts.main')

@section('title', $product->name)

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="mb-6 rounded-md bg-green-100 px-4 py-3 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6">
            <a href="{{ route('products.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Products
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <!-- Header Section -->
            <div class="p-8 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            {{ $product->name }}
                        </h1>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">SKU: {{ $product->sku }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Stock</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $product->stock }}</p>
                    </div>
                </div>

                <div class="text-4xl font-bold text-blue-600 dark:text-blue-400">
                    ${{ number_format($product->price, 2) }}
                </div>
            </div>

            <div class="p-8">
                @if($product->description)
                    <div class="mb-8">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Description</h2>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $product->description }}</p>
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic mb-8">No description provided.</p>
                @endif

                    <div class="flex flex-wrap gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('products.edit', $product) }}"
                           class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700">
                            Edit Product
                        </a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-6 py-3 bg-red-600 text-white rounded-md font-medium hover:bg-red-700">
                                Delete Product
                            </button>
                        </form>

                        <form action="{{ route('products.email', $product) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-md font-medium hover:bg-green-700">
                                Send Product Email
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
