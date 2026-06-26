<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $productId = $request->product_id;

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $product = Product::find($productId);
            
            $cart[$productId] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->sale_price ?? $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        $cartCount = 0;
        foreach ($cart as $item) {
            $cartCount += $item['quantity'];
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم إضافة المنتج إلى السلة بنجاح!',
            'cart_count' => $cartCount
        ]);
    }

    public function getItems() 
{
    return response()->json([
        'items' => session()->get('cart', [])
    ]);
}

public function clear()
{
    session()->forget('cart');

    return response()->json([
        'status' => 'success',
        'message' => 'تم تفريغ السلة بنجاح'
    ]);
}
}