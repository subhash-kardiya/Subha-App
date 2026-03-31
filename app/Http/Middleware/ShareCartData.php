<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareCartData
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
            $cartCount = $cart ? $cart->item_count : 0;
            $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
        } else {
            $sessionId = session()->getId();
            $cart = \App\Models\Cart::where('session_id', $sessionId)->first();
            $cartCount = $cart ? $cart->item_count : 0;
            $wishlistCount = 0;
        }

        View::share('cartCount', $cartCount);
        View::share('wishlistCount', $wishlistCount);

        return $next($request);
    }
}
