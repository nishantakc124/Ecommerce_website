<?php

use App\Http\Controllers\admin\blogscontroller;
use App\Http\Controllers\admin\Latestcontroller;
use App\Http\Controllers\admin\Popularcontroller;
use App\Http\Controllers\admin\shopcontroller;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\public\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/',[PublicController::class,'welcome'])->name('/');

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// Cart Routes
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart');
Route::post('/update-cart', [CartController::class, 'updateCart'])->name('cart.update');
Route::delete('/remove-from-cart', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart-count', [CartController::class, 'getCartCount'])->name('cart.count');

Route::get('/checkout',[PublicController::class,'checkout'])
->middleware(['user.roll'])->name('checkout');

Route::get('/pp',function(){
    return view('single-product-page');
});


// blog

route::get('/blog',[blogscontroller::class,'index'])->name('blog');
route::get('/blogcreate',[blogscontroller::class,'view'])->name('blogcreate');
route::get('/blogedit{id}',[blogscontroller::class,'edit'])->name('blogedit');
route::post('/blogsumit',[blogscontroller::class,'sumit'])->name('blogsumit');
route::post('/blogsupdate{id}',[blogscontroller::class,'update'])->name('blogs.update');
route::delete('/blogsdel{id}',[blogscontroller::class,'del'])->name('blogsdel');

// popular

route::get('/popular',[Popularcontroller::class,'index'])->name('popular');
route::get('/popularcreate',[Popularcontroller::class,'view'])->name('popularcreate');
route::get('/popularedit{id}',[Popularcontroller::class,'edit'])->name('popularedit');
route::post('/popularsumit',[Popularcontroller::class,'sumit'])->name('popularsumit');
route::post('/popularupdate/{id}',[Popularcontroller::class,'update'])->name('popular.update');
route::delete('/popularsdel{id}',[Popularcontroller::class,'del'])->name('populardel');


// latest


route::get('/latest',[Latestcontroller::class,'index'])->name('latest');
route::get('/latestcreate',[Latestcontroller::class,'view'])->name('latestcreate');
route::get('/latestedit{id}',[Latestcontroller::class,'edit'])->name('latestedit');
route::post('/latestsumit',[Latestcontroller::class,'sumit'])->name('latestsumit');
route::post('/latestupdate/{id}',[Latestcontroller::class,'update'])->name('latest.update');
route::delete('/latestdel{id}',[Latestcontroller::class,'del'])->name('latestdel');


// shop


route::get('/shop',[shopcontroller::class,'index'])->name('shop');
route::get('/shopcreate',[shopcontroller::class,'view'])->name('shopcreate');
route::get('/shopedit{id}',[shopcontroller::class,'edit'])->name('shopedit');
route::post('/shopsumit',[shopcontroller::class,'sumit'])->name('shopsumit');
route::post('/shopupdate{id}',[shopcontroller::class,'update'])->name('shop.update');
route::delete('/shopdel{id}',[shopcontroller::class,'del'])->name('shopdel');
