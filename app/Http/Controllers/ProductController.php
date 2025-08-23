<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\PaginationResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10); // Default 10 products per page
        $currentPage = $request->get('page', 1); // Get current page from request
        
        $products = Product::paginate($perPage, ['*'], 'page', $currentPage);
        
        return Inertia::render('admin/products/index', [
            'products' => ProductResource::collection($products)->resolve(),
            'pagination' => (new PaginationResource($products))->resolve()
        ]);
    }

    public function getProducts()
    {
        $products = Product::all();
        return ProductResource::collection($products);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new ProductResource($product)
        ]);
    }

    public function store(ProductRequest $request){
        $path = $request->file('image')?->store('products', 'public');

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $path
        ]);

        return response()->json([
            'message' => 'تم حفظ المنتج بنجاح'
        ]);
    }

    public function update($id, ProductRequest $request)
    {
        $product = Product::find($id);
        $path = $product->image;
        if($request->hasFile('image')){
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')?->store('products', 'public');
        }
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $path
        ]);

        return response()->json([
            'message' => 'تم تعديل المنتج بنجاح'
        ]);
    }

    public function delete($id)
    {
        $product = Product::find($id);
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return response()->json([
            'message' => 'تم حذف المنتج بنجاح'
        ]);
    }
}
