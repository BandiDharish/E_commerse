<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BackendController\AddressController;
// Backend Controllers
use App\Http\Controllers\BackendController\CategoryController;
use App\Http\Controllers\BackendController\CheckoutController;
use App\Http\Controllers\BackendController\DashboardController;
use App\Http\Controllers\BackendController\OrdersController;
use App\Http\Controllers\BackendController\ProductController;
use App\Http\Controllers\BackendController\ShopController;
use App\Http\Controllers\BackendController\WishlistController;
 use App\Http\Controllers\BackendController\PaymentController;
use App\Http\Controllers\CartController;
// Authentication Controllers
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ReviewController;
/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontendController::class, 'index'])->name('pages.index');
Route::get('/account-page', [FrontendController::class, 'accountPage'])->name('account.account-page');
Route::get('/blog', [FrontendController::class, 'blog'])->name('blog.blog');
Route::get('/blog-single', [FrontendController::class, 'blogSingle'])->name('blog.blog-single');
Route::get('/collection', [FrontendController::class, 'collection'])->name('products.collection');
Route::get('/compare', [FrontendController::class, 'compare'])->name('products.compare');
Route::get('/shop-filter/{slug}', [ShopController::class, 'index'])->name('products.shop-filter');
Route::get('/product-details/{id}', [FrontendController::class, 'productdetails'])->name('products.productdetails');
Route::get('/about-us', [FrontendController::class, 'about'])->name('about');
Route::get('/contact', [FrontendController::class, 'contact'])->name('info.contact');
Route::get('/before-you-leave', [FrontendController::class, 'beforeYouLeave'])->name('info.before-you-leave');
Route::get('/faqs', [FrontendController::class, 'faqs'])->name('info.faqs');
Route::get('/terms-and-conditions', [FrontendController::class, 'termsAndConditions'])->name('info.terms-and-conditions');
Route::get('/return-and-refund', [FrontendController::class, 'returnandrefund'])->name('info.return-and-refund');
Route::get('/invoice', [FrontendController::class, 'invoice'])->name('orders.invoice');
Route::get('/thank-you', [FrontendController::class, 'thankyou'])->name('orders.thankyou');
Route::get('/order-tracking', [FrontendController::class, 'orderTracking'])->name('orders.order-tracking');
Route::post('/review/store',[ReviewController::class, 'store'])->name('review.store');


/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])->name('admin.login.store');
  
});
/*
|--------------------------------------------------------------------------
| Public Cart + Wishlist
|--------------------------------------------------------------------------
*/
  
    Route::get('/view-cart', [CartController::class, 'viewCart'])->name('cart.viewcart');
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart/remove/{id}', [CartController::class, 'removeCart'])->name('cart.remove');
    Route::post('/cart/update/{id}', [CartController::class, 'updateCart'])->name('cart.update');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('cart.wishlist');
    Route::get('/wishlist/toggle/{id}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    // order
    Route::post('/admin/order-status/{id}', [DashboardController::class, 'updateOrderStatus'])->name('order.status.update');
    Route::get('/admin/orders', [DashboardController::class, 'orders'])->name('orders.index');


    // Checkout & Orders
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('cart.checkout');
    Route::post('/place-order', [OrdersController::class, 'store'])->name('place.order');
    Route::get('/account-orders', [OrdersController::class, 'myOrders'])->name('account.account-orders');
    Route::post('/store-address', [CheckoutController::class, 'storeAddress'])->name('checkout.storeAddress');
    Route::post('/razorpay/order', [OrdersController::class, 'createRazorpayOrder'])->name('razorpay.order');

    Route::post('/payment-success', [OrdersController::class, 'paymentSuccess'])->name('payment.success');

    Route::get('/address/delete/{id}', [AddressController::class, 'destroy'])->name('address.delete');
   Route::post('/address/store', [AddressController::class, 'store'])->name('address.store');


Route::post('/razorpay/create-order',[PaymentController::class, 'createOrder'])->name('razorpay.create.order');

Route::post('/razorpay/payment-success',[PaymentController::class, 'paymentSuccess'])->name('razorpay.payment.success');
Route::get('/order-tracking/{id}',[OrdersController::class, 'tracking'])->name('orders.order-tracking');

});
// Category
Route::prefix('admin/category')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
});

// Product
Route::prefix('admin/product')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('product.index');
    Route::get('/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');
});
