<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Insert Product</h1>
        
        <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if(isset($product))
                @method('PUT')
                {{-- <input type="hidden" name="_method" value="PUT"> --}}
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Name Product:</label>
                    <input type="text" name="name_product"  
                           value="{{ $product->name_product ?? '' }}"
                           class="mt-1 w-full border rounded-md p-2 focus:ring-2 focus:ring-blue-500 outline-none @error('name_product') border-red-500 bg-red-50 @enderror">
                    @error('name_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Code Product:</label>
                    <input type="text" name="code_product"  
                           value="{{ $product->code_product ?? '' }}"
                           class="mt-1 w-full border rounded-md p-2 focus:ring-2 focus:ring-blue-500 outline-none @error('code_product') border-red-500 bg-red-50 @enderror">
                    @error('code_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Price Product:</label>
                    <input type="number" name="price_product"  
                           value="{{ $product->price_product ?? '' }}"
                           class="mt-1 w-full border rounded-md p-2 @error('price_product') border-red-500 @enderror">
                    @error('price_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Quantity Product:</label>
                    <input type="number" name="quantity_product"  
                           value="{{ $product->quantity_product ?? '' }}"
                           class="mt-1 w-full border rounded-md p-2 @error('quantity_product') border-red-500 @enderror">
                    @error('quantity_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Category Product:</label>
                <input type="text" name="category_product"  
                       value="{{ $product->category_product ?? '' }}"
                       class="mt-1 w-full border rounded-md p-2 @error('category_product') border-red-500 @enderror">
                @error('category_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t pt-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Image Product:</label>
                    <input type="file" name="image_product" 
                           value="{{ $product->image_product ?? '' }}"
                           class="mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('image_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">File Product (PDF/Doc):</label>
                    <input type="file" name="file_product" 
                           value="{{ $product->file_product ?? '' }}"
                           class="mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100">
                    @error('file_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Status Product:</label>
                <select name="status_product" 
                        {{-- value="{{ old('status_product') }}" --}}
                        {{-- value="{{ $product->status_product ?? '' }}" --}}
                        class="mt-1 w-full border rounded-md p-2 outline-none @error('status_product') border-red-500 @enderror">
                    <option value="">Status</option>
                    <option value="available" {{ isset($product) && $product->status_product == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="unavailable" {{ isset($product) && $product->status_product == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
                @error('status_product') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4">
                {{-- <a href="{{ route('products.show') }}"> --}}
                    <button type="submit" 
                            class="w-full bg-indigo-600 text-white font-bold py-3 rounded-md hover:bg-indigo-700 transition duration-200 shadow-md">
                        INSERT PRODUCT
                    </button>
                {{-- </a> --}}
            </div>
        </form>
    </div>
</div>