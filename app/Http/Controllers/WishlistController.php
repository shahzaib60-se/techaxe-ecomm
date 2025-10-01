<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = Wishlist::with('items')->where('user_id', Auth::id())->first();
        return view('pages.wishlist', ['wishlist' => $wishlist]);
    }

    public function add(Request $request)
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);

        // Prevent duplicates
        $exists = $wishlist->items()->where('name', $request->name)->where('price', $request->price)->exists();
        if (!$exists) {
            $wishlist->items()->create([
                'name' => $request->name,
                'image' => $request->image,
                'price' => $request->price,
            ]);
        }

        return response()->json(['success' => true]);
    }

    // Remove item from wishlist
    public function remove(Request $request)
{
    $wishlist = Wishlist::findOrFail($request->wishlist_id);

    $wishlist->items()
        ->where('name', $request->name)
        ->where('price', $request->price)
        ->where('image', $request->image)
        ->first()
        ?->delete();

    return response()->json(['message' => 'Removed from wishlist']);
}


    // Move item from wishlist to cart and remove from wishlist
    public function moveToCart(Request $request)
    {
        $user = Auth::user();

        // Find or create the user's cart
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // Add to cart
        CartItem::create([
            'cart_id' => $cart->id,
            'name' => $request->name,
            'image' => $request->image,
            'price' => $request->price,
            'quantity' => 1,
        ]);

        // Remove from wishlist
        WishlistItem::where('wishlist_id', $request->wishlist_id)
                    ->where('name', $request->name)
                    ->delete();

        return response()->json(['success' => true]);
    }

}
