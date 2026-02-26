<?php

namespace App\Http\Controllers;
use App\Models\product;

use Illuminate\Http\Request;
use App\Models\Category;
class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        return view('product.show', compact('product'));
    }
public function offers(Request $request)
{
    $categories = Category::all();

    $query = Product::query()
        ->whereNotNull('offer_price')
        ->where('offer_price', '>', 0)
        ->whereColumn('offer_price', '<', 'price');

    // 🔍 Search filter
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // 🏷 Category filter
    if ($request->filled('category') && $request->category !== 'all') {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    // ↕ Sort filter
    switch ($request->sort) {
        case 'name_asc':
            $query->orderBy('name', 'asc');
            break;
        case 'name_desc':
            $query->orderBy('name', 'desc');
            break;
        case 'price_low_high':
            $query->orderBy('offer_price', 'asc');
            break;
        case 'price_high_low':
            $query->orderBy('offer_price', 'desc');
            break;
        default:
            $query->latest();
    }

    $products = $query->paginate(12)->withQueryString();

    return view('offers', compact('categories', 'products'));
}

}
