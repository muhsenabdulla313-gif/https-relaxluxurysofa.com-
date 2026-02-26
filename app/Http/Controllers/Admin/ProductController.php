<?php

namespace App\Http\Controllers\Admin;
use App\Models\Subcategory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;



class ProductController extends Controller
{
   public function index(Request $request)
{
    $categories = Category::all();

    $categoryId = $request->category_id_index;
    $subcategoryId = $request->subcategory_id_index;

    $query = Product::with('subcategory.category');

    if ($categoryId) {
        $query->whereHas('subcategory', function ($q) use ($categoryId) {
            $q->where('category_id', $categoryId);
        });
    }

    if ($subcategoryId) {
        $query->where('subcategory_id', $subcategoryId);
    }
    $products = $query->paginate(10);

    $products = ($categoryId && $subcategoryId)
        ? $query->paginate(10)
        : collect([]); 
            if (!$categoryId || !$subcategoryId) {
        $products = new \Illuminate\Pagination\LengthAwarePaginator(
            collect([]),
            0,           
            10,       
            request()->get('page', 1),
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    return view('admin.products.index', compact(
        'products',
        'categories',
        'categoryId',
        'subcategoryId'
    ));
}

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subcategory_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'images.*' => 'nullable|image',
        ]);

        $data = $request->all();

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('products', 'public');
            }
            $data['images'] = $paths;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $subcategories = Subcategory::where('category_id', $product->subcategory->category_id)->get();

        return view('admin.products.edit', compact('product', 'categories', 'subcategories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'subcategory_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'images.*' => 'nullable|image',
        ]);

        $data = $request->all();

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $img) {
                $paths[] = $img->store('products', 'public');
            }
            $data['images'] = $paths;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Deleted successfully.');
    }
}