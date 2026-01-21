<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }
    
    public function ajaxStore(Request $request)
    {
        try {
            \Log::info('Product Store Request:', $request->all());
            \Log::info('Files:', ['has_file' => $request->hasFile('image')]);
            
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|max:255|unique:products,name',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $data = $request->only(['category_id', 'name', 'description', 'price', 'stock']);
            
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $data['image'] = $imagePath;
                \Log::info('Image uploaded:', ['path' => $imagePath]);
            } else {
                \Log::info('No image uploaded');
            }

            \Log::info('Creating product with data:', $data);
            $product = Product::create($data);

            \Log::info('Product created:', ['id' => $product->id]);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'image' => $product->image,
                    'category' => [
                        'id' => $product->category->id ?? null,
                        'name' => $product->category->name ?? 'Uncategorized'
                    ]
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Product Store Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    public function ajaxIndex()
    {
        try {
            $products = Product::with(['category'])
                ->latest()
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'description' => $product->description,
                        'price' => $product->price,
                        'stock' => $product->stock,
                        'image' => $product->image ? asset('storage/' . $product->image) : null,
                        'category' => [
                            'id' => $product->category->id ?? null,
                            'name' => $product->category->name ?? 'Uncategorized'
                        ],
                        'created_at' => $product->created_at->toDateTimeString(),
                        'updated_at' => $product->updated_at->toDateTimeString()
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $products
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Product AJAX Index Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }
}