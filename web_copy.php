<?php
use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\Admin\CareerController as AdminCareerController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\Admin\MembershipController as AdminMembershipController;





Route::get('/', [Homecontroller::class, 'index'])->name('index');
Route::get('/about', [Homecontroller::class, 'about'])->name('about');
Route::get('/contact', function () {
    return view('contact'); })->name('contact');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');
Route::get('/offers', [ProductController::class, 'offers'])->name('offers');
Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::post('/membership/store',[MembershipController::class,'store'])->name('membership.store');

Route::get('/careers', [CareerController::class, 'index'])->name('careers');

Route::get('/admin/get-subcategories/{category_id}', function($category_id) {
    return \App\Models\Subcategory::where('category_id', $category_id)->get();
});




Route::get('/dashboard', function () {
    return view('layouts.admin'); })->name('dashboad');



Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('careers/{career}/applicants', [AdminCareerController::class, 'applicants'])
        ->name('careers.applicants');
    Route::resource('galleries', AdminGalleryController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', AdminProductController::class);
    Route::resource('contacts', AdminContactController::class);
    Route::resource('careers', AdminCareerController::class);
    Route::resource('testimonials', TestimonialController::class);

    Route::resource('subcategories', SubcategoryController::class);

  Route::resource('memberships', AdminMembershipController::class)
        ->only(['index', 'show', 'destroy']);
    Route::resource('products', AdminProductController::class);



});
