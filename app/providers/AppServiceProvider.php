<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

use App\Models\Wishlist;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
    View::composer('*', function ($view) {

    $wishlistCount = Auth::check()? Wishlist::where('user_id', Auth::id())->count(): 0;

    $view->with('wishlistCount', $wishlistCount);
    
});
}
}