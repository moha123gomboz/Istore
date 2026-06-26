<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Banner; // إذا كنت تريد جلب البانرات أيضاً مستقبلاً
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Review;
class HomeController extends Controller
{
    public function index()
    {
     $cart = session()->get('cart', []);
    $cartCount = 0;
    foreach ($cart as $item) { $cartCount += $item['quantity']; }
    $wishlistCount = count(session()->get('wishlist', []));
        $categories = Category::all();
        $banners = Banner::where('is_active', true)->get();
        $recommendedProducts = Product::where('is_recommended', true)->latest()->take(6)->get();

        $bestsellerProducts = Product::where('is_bestseller', true)->latest()->take(6)->get();

        $flashSaleProducts = Product::where('in_flash_sale', true)->latest()->take(4)->get();
        $reviews = Review::with('user')->latest()->take(6)->get();

        return view('welcome', compact('recommendedProducts', 'bestsellerProducts','reviews', 'flashSaleProducts','banners','categories','cartCount', 'wishlistCount'));
    }
}