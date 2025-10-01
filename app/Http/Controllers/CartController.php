<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request)
{
    $user = Auth::user();

    $cart = Cart::firstOrCreate(['user_id' => $user->id]);

    // Match by name, price, and image — so only identical items are grouped
    $item = $cart->items()
        ->where('name', $request->name)
        ->where('price', $request->price)
        ->where('image', $request->image)
        ->first();

    if ($item) {
        $item->increment('quantity');
    } else {
        $cart->items()->create([
            'name' => $request->name,
            'image' => $request->image,
            'price' => $request->price,
            'quantity' => 1,
        ]);
    }
     session()->put('cart', $cart);

    return response()->json(['message' => 'Added to cart']);
}

    public function get()
    {
        $cart = Cart::where('user_id', Auth::id())->with('items')->first();

        return response()->json([
            'items' => $cart ? $cart->items : [],
            'total' => $cart ? $cart->items->sum(fn($item) => $item->price * $item->quantity) : 0
        ]);
    }

    public function remove(CartItem $item)
    {
        $item->delete();
        return response()->json(['message' => 'Item removed']);
    }
}
