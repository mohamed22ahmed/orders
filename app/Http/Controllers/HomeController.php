<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\FilterResource;
use App\Models\Product;
use Inertia\Inertia;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function products(Request $request)
    {
        $perPage = $request->get('per_page', 5);
        $currentPage = $request->get('page', 1);
        $filter = $request->get('filter', 'all');
        $sort = $request->get('sort', 'latest');
        
        $query = Product::query();
        
        if ($filter === 'available') {
            $query->where('stock', '>', 0);
        } elseif ($filter === 'out') {
            $query->where('stock', '=', 0);
        }
        
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }
        
        $products = $query->paginate($perPage, ['*'], 'page', $currentPage);
        
        // Prepare data for resources
        $paginationData = new PaginationResource($products);
        $filterData = new FilterResource((object)['filter' => $filter, 'sort' => $sort]);
        
        return Inertia::render('index', [
            'products' => ProductResource::collection($products)->resolve(),
            'pagination' => $paginationData->resolve(),
            'filters' => $filterData->resolve(),
            'meta' => [
                'total_products' => $products->total(),
                'showing' => $products->count() . ' of ' . $products->total() . ' products',
                'current_page_info' => 'Page ' . $products->currentPage() . ' of ' . $products->lastPage(),
            ]
        ]);
    }

    public function product($id)
    {
        $product = Product::find($id);
        return Inertia::render('product', [
            'product' => $product
        ]);
    }
}
