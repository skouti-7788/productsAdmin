@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">
    <div class="flex justify-between items-center mb-6 border-b-2 border-indigo-500 pb-2">
        <a class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" href="{{ route('products.create') }}">+ ajouter</a>
        <h3 class="text-2xl font-bold text-gray-800">
            Products List
        </h3>
        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-semibold">
            Total: {{ $products->count() }}
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 border border-gray-200">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                <tr>
                    <th class="px-4 py-3 border">Image</th>
                    <th class="px-4 py-3 border">Name</th>
                    <th class="px-4 py-3 border">Code</th>
                    <th class="px-4 py-3 border">Price</th>
                    <th class="px-4 py-3 border">Qty</th>
                    <th class="px-4 py-3 border">Category</th>
                    <th class="px-4 py-3 border">Status</th>
                    <th class="px-4 py-3 border">File</th>
                    <th class="px-4 py-3 border text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="bg-white border-b hover:bg-gray-50 transition">
                    <td class="px-4 py-3 border text-center">
                        @if($product->image_product)
                            <img src="{{ asset('storage/products/' . $product->image_product) }}" 
                                 alt="Product" 
                                 class="w-16 h-16 object-cover rounded-md shadow-sm border border-gray-200 mx-auto">
                        @else
                            <span class="text-gray-400 text-xs italic">No Image</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 border font-semibold text-gray-900">
                        {{ $product->name_product }}
                    </td>

                    <td class="px-4 py-3 border font-mono">
                        {{ $product->code_product }}
                    </td>

                    <td class="px-4 py-3 border text-green-600 font-bold">
                        {{ $product->price_product }} $
                    </td>

                    <td class="px-4 py-3 border">
                        {{ $product->quantity_product }}
                    </td>

                    <td class="px-4 py-3 border">
                        <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs">
                            {{ $product->category_product }}
                        </span>
                    </td>

                    <td class="px-4 py-3 border">
                        @if($product->status_product == 'available')
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Available
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Unavailable
                            </span>
                        @endif
                    </td>

                    <td class="px-4 py-3 border text-center">
                        @if($product->file_product) 
                            <a href="{{ asset('storage/products/' . $product->file_product) }}" 
                               target="_blank" 
                               class="text-indigo-600 hover:text-indigo-900 font-bold text-xs underline">
                                View File
                            </a>
                        @else
                            <span class="text-gray-300">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 border text-center space-x-2">
                        <a href="{{ route('products.edit', $product->id) }}" 
                           class="text-blue-600 hover:text-blue-900 font-bold text-xs">
                            Edit
                        </a>
                        <form action="{{ route('products.delete', $product->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-900 font-bold text-xs"
                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection