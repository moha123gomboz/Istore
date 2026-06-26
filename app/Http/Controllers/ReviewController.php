<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Routing\Controllers\HasMiddleware; // 🌟 سطر جديد
use Illuminate\Routing\Controllers\Middleware;    // 🌟 سطر جديد

class ReviewController extends Controller implements HasMiddleware // 🌟 أضف implements هنا
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: ['store']),
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $review = new Review();
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        
$review->comment = $request->comment;
$review->user_id = auth()->id();

$review->client_name = auth()->user()->name; 

$review->save();
        return redirect()->back()->with('success', 'تم نشر تعليقك بنجاح!');
    }
}