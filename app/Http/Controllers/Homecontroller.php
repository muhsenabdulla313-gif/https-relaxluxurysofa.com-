<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Testimonial;
class Homecontroller extends Controller
{

public function index()
{
$testimonials = Testimonial::latest()->get();

$galleries = Gallery::where('type', 'image') ->latest()->take(10) ->get();
    $categories = Category::all(); 
    return view('index', compact('categories','galleries','testimonials'));
}
public function about(){
       
$testimonials = Testimonial::latest()->get();

return view('about',compact('testimonials'));



}
public function dashboard()
{
    return redirect()->route('admin.galleries.index');
}
public function socialmedia(){
    return view('link');
}

}

