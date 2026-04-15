<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->string('category')->toString();
        $search = $request->string('search')->toString();

        $products = Product::query()
            ->with(['category', 'store'])
            ->where('is_active', true)
            ->when($category !== '', function ($query) use ($category) {
                $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $category));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($productQuery) use ($search) {
                    $productQuery
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%')
                        ->orWhereHas('store', function ($storeQuery) use ($search) {
                            $storeQuery->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->latest()
            ->paginate(16)->withQueryString();

        return view('storefront.index', [
            'products' => $products,
            'featuredProducts' => Product::query()
                ->with(['category', 'store'])
                ->where('is_active', true)
                ->where('is_featured', true)
                ->take(4)
                ->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'currentCategory' => $category,
            'search' => $search,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('storefront.show', [
            'product' => $product->load(['category', 'store']),
            'relatedProducts' => Product::query()
                ->with(['category', 'store'])
                ->where('is_active', true)
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->take(4)
                ->get(),
        ]);
    }

    public function store(\App\Models\Store $store)
    {
        abort_unless($store->is_active, 404);

        $products = Product::query()
            ->with(['category', 'store'])
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->latest()
            ->paginate(16);

        return view('storefront.store', [
            'store' => $store,
            'products' => $products,
        ]);
    }
}
