<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Facades\Cart;

class ShareCart
{
    public function handle(Request $request, Closure $next)
    {
        view()->share('cart', Cart::contents());
        view()->share('cart_total_items', Cart::totalItems());
        view()->share('cart_total_price', Cart::totalPrice());

        return $next($request);
    }
}
