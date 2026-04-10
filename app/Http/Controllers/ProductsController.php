<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    public function index()
    {   
        $products = Product::all();
        return view('products.afficher',compact('products'));
    }
    public function showCreate()

    {   
        //  $product = '';
        return view('products.product' );
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_product' => 'required|string|min:3',
            'code_product' => 'required|string|regex:/^RPROD-[0-9]{3}$/|unique:products,code_product',
            'price_product' => 'required|numeric|gt:0',
            'quantity_product' => ['required','integer','min:0',
            Rule::requiredIf($request->status_product == 'available'),
            $request->status_product == 'available' ? 'gt:0' : '',
            ],
            'category_product' => 'required|string',
            'image_product' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_product' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'status_product' => 'required|string|in:available,unavailable',
        ],[

            'name_product.required' => 'Please enter the product name.',
            'code_product.required' => 'Please enter the product code.',
            'code_product.regex' => 'The product code must follow the format RPROD-XXX, where XXX is a three-digit number.',
            'price_product.required' => 'Please enter the product price.',
            'price_product.numeric' => 'The product price must be a number.',
            'price_product.gt' => 'The product price must be a positive number.',
            'quantity_product.required' => 'Please enter the product quantity.',
            'quantity_product.integer' => 'The product quantity must be an integer.',
            'quantity_product.min' => 'The product quantity must be at least 0.',
            'category_product.required' => 'Please enter the product category.',
            'image_product.required' => 'Please upload an image of the product.',
            'image_product.image' => 'The uploaded file must be an image.',
            'image_product.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'image_product.max' => 'The image may not be greater than 2048 kilobytes.',
            'file_product.required' => 'Please upload a file for the product.',
            'file_product.file' => 'The uploaded file must be a valid file.',
            'file_product.mimes' => 'The file must be a file of type: pdf, doc, docx.',
            'file_product.max' => 'The file may not be greater than 2048 kilobytes.',
            'status_product.required' => 'Please select the product status.',
            'status_product.in' => 'The selected status is invalid. Please choose either "available" or "unavailable".',
        ]);
        if($request->hasFile('image_product')) {
            $imagePath = $request->file('image_product')->store('products','public');
            $validated['image_product'] = basename($imagePath);
        }
        if($request->hasFile('file_product')) {
            $filePath = $request->file('file_product')->store('products','public');
            $validated['file_product'] = basename($filePath);
        }
        Product::create($validated);
        $products = Product::all();
        return view('products.afficher',compact('products'))->with('success', 'Product updated successfully!');
    }
    public function showUpdate($id)
    {
        $product = Product::findOrFail($id);
        return view('products.product', compact('product'));
    }
    public function update(Request $request,$id)
    {   
        $product = Product::findOrFail($id);
          $validated = $request->validate([
            'name_product' => 'required|string|min:3',
            'code_product' => [
                                'required',
                                'string',
                                'regex:/^RPROD-[0-9]{3}$/',
                                // Rule::unique('products')->ignore($id),
                            ],
            'quantity_product' => ['required','integer','min:0',
            Rule::requiredIf($request->status_product == 'available'),
            $request->status_product == 'available' ? 'gt:0' : '',
            ],
            'category_product' => 'required|string',
            // 'image_product' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'file_product' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'image_product' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_product' => 'nullable|file|mimes:pdf,doc,docx|max:2048',

            'status_product' => 'required|string|in:available,unavailable',
        ],[

            'name_product.required' => 'Please enter the product name.',
            'code_product.required' => 'Please enter the product code.',
            'code_product.regex' => 'The product code must follow the format RPROD-XXX, where XXX is a three-digit number.',
            'price_product.required' => 'Please enter the product price.',
            'price_product.numeric' => 'The product price must be a number.',
            'price_product.gt' => 'The product price must be a positive number.',
            'quantity_product.required' => 'Please enter the product quantity.',
            'quantity_product.integer' => 'The product quantity must be an integer.',
            'quantity_product.min' => 'The product quantity must be at least 0.',
            'category_product.required' => 'Please enter the product category.',
            'image_product.required' => 'Please upload an image of the product.',
            'image_product.image' => 'The uploaded file must be an image.',
            'image_product.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'image_product.max' => 'The image may not be greater than 2048 kilobytes.',
            'file_product.required' => 'Please upload a file for the product.',
            'file_product.file' => 'The uploaded file must be a valid file.',
            'file_product.mimes' => 'The file must be a file of type: pdf, doc, docx.',
            'file_product.max' => 'The file may not be greater than 2048 kilobytes.',
            'status_product.required' => 'Please select the product status.',
            'status_product.in' => 'The selected status is invalid. Please choose either "available" or "unavailable".',
        ]);
        if($request->hasFile('image_product')) {
            if($request->image_product) {
                Storage::disk('public')->delete('products/' . $product->image_product);
            }
 
            $imagePath = $request->file('image_product')->store('products','public');
            $validated['image_product'] = basename($imagePath);
        }
        if($request->hasFile('file_product')) {
            if($request->file_product) {
                Storage::disk('public')->delete('products/' . $product->file_product);
            }
            $filePath = $request->file('file_product')->store('products','public');
            $validated['file_product'] = basename($filePath);
        }
        $product->update($validated);
        $products = Product::all();
        return view('products.afficher',compact('products'))->with('success', 'Product updated successfully!');
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}
