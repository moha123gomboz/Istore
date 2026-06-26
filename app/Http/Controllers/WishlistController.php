<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $productId = $request->product_id;

        $wishlist = session()->get('wishlist', []);

        $isAdded = false;

        if (in_array($productId, $wishlist)) {
            $wishlist = array_diff($wishlist, [$productId]);
            $isAdded = false;
        } else {
            $wishlist[] = $productId;
            $isAdded = true;
        }

        session()->put('wishlist', array_values($wishlist));
        return response()->json([
            'status' => 'success',
            'is_added' => $isAdded,
            'wishlist_count' => count($wishlist)
        ]);
    }

    public function getItems() 
{
    $ids = session()->get('wishlist', []);
    
    $products = \App\Models\Product::whereIn('id', $ids)->get();
    
    return response()->json([
        'items' => $products
    ]);
}

public function clear()
{
    session()->forget('wishlist');

    return response()->json([
        'status' => 'success',
        'message' => 'تم تفريغ قائمة المفضلة بنجاح'
    ]);
}
}