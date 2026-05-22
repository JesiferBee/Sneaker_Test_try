<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;

class SneakerProductController extends Controller
{
    public function index(Request $request): View
    {
        $brands = Brand::all();
        
        // Dynamic Pipeline Query Filtering
        $products = Product::with(['brand'])
            ->when($request->filled('brand'), fn(Builder $query) => 
                $query->whereHas('brand', fn(Builder $q) => $q->where('slug', $request->brand))
            )
            ->when($request->filled('size'), fn(Builder $query) => 
                $query->whereHas('stocks', fn(Builder $q) => $q->where('size', $request->size)->where('quantity', '>', 0))
            )
            ->when($request->filled('price_range'), function(Builder $query) use ($request) {
                [$min, $max] = explode('-', $request->price_range);
                $query->whereBetween('price', [(float)$min, (float)$max]);
            })
            ->when($request->filled('search'), fn(Builder $query) => 
                $query->where(fn(Builder $q) => 
                    $q->where('name', 'like', "%{$request->search}%")
                      ->orWhere('sku', 'like', "%{$request->search}%")
                )
            )
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(16)
            ->withQueryString();

        $featuredProducts = Product::with(['brand'])->where('is_featured', true)->take(6)->get();

        return view('sneakers.index', compact('products', 'brands', 'featuredProducts'));
    }

    public function show(string $slug): View
    {
        $product = Product::with(['brand', 'stocks' => fn($query) => $query->where('quantity', '>', 0)])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('sneakers.show', compact('product'));
    }
}