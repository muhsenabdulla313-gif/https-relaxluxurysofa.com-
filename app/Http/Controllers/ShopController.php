<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
class ShopController extends Controller
{
 public function index(Request $request)
{
    $categories = Category::with('subcategories')->get();

    $query = Product::with('subcategory.category');

    // Filter by CATEGORY
    if ($request->filled('category') && $request->category !== 'all') {
        $query->whereHas('subcategory.category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    // Filter by SUBCATEGORY
    if ($request->filled('subcategory') && $request->subcategory !== 'all') {
        $query->whereHas('subcategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Search
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Sorting
    switch ($request->sort) {
        case 'name_asc': $query->orderBy('name'); break;
        case 'name_desc': $query->orderByDesc('name'); break;
        case 'price_low_high': $query->orderBy('price'); break;
        case 'price_high_low': $query->orderByDesc('price'); break;
        default: $query->latest(); break;
    }

    $products = $query->paginate(9)->withQueryString();

    return view('shop', compact('products', 'categories'));
}

}
