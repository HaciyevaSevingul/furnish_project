<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AboutController, HomeController, ShopController, CategoryController, 
    ProductController, PostController, ContactController, BlogController, 
    ServicesController, ContactusController, NewsletterController
};use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\Admin\{

    DashboardController, UserController, TeamController, 
    ProductController as AdminProductController,
    CategoryController as AdminCategoryController,
    PostController as AdminPostController,
    ContactController as AdminContactController,
    NewsletterController as AdminNewsletterController
};


// Frontend Yolları
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/contactus', [ContactusController::class, 'create']);
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/admin/testimonial/create', [TestimonialController::class, 'create'])->name('testimonial.create');
Route::post('/admin/testimonial/store', [TestimonialController::class, 'store'])->name('testimonial.store');
// Əvvəlki kodunuzu bu şəkildə dəyişin:
Route::get('/admin/testimonials', [TestimonialController::class, 'indexAdmin'])->name('admin.testimonial.index');
Route::delete('/admin/testimonial/{id}', [TestimonialController::class, 'destroy'])->name('testimonial.destroy');

// Admin Yolları
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('posts', PostController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('newsletters', AdminNewsletterController::class);
});