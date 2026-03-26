<?php

namespace App\Providers;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use App\Models\ProductType;
use App\Models\Product;
use App\Models\Cart;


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
    view()->share('loai_sp', ProductType::all());

    view()->composer('page.loai_sanpham', function($view){

        $product_new = Product::where('new',1)
                        ->orderBy('id','DESC')
                        ->skip(1)
                        ->take(8)
                        ->get();

        $view->with('product_new',$product_new);
    });

   view()->composer('header', function ($view) {
        if (Session::has('cart')) {
            $oldCart = Session::get('cart');
            $cart = new Cart($oldCart);
            $view->with([
                'cart' => Session::get('cart'), 
                'product_cart' => $cart->items, 
                'totalPrice' => $cart->totalPrice, 
                'totalQty' => $cart->totalQty
            ]);
        }
   });
}
}
