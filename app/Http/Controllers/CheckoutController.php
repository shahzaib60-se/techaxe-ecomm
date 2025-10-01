<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\ShippingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BillingDetail;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function showShippingForm()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $total = $cart->items->sum(fn($item) => $item->price * $item->quantity);

        return view('pages.checkout.shipping-details', [
            'cart' => $cart,
            'items' => $cart->items,
            'total' => $total,
        ]);
    }

    public function storeShippingDetails(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'order_notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $total = $cart->items->sum(fn($item) => $item->price * $item->quantity);

        // ✅ Generate order number here
        $orderNumber = strtoupper(\Illuminate\Support\Str::random(10));

        // ✅ Save order number into session for billing to use
        session(['current_order_number' => $orderNumber]);

        // ✅ Store shipping details with order number
        ShippingDetail::create([
            ...$validated,
            'cart_items' => $cart->items->toArray(),
            'total' => $total,
            'user_id' => $user->id,
            'order_number' => $orderNumber,
        ]);

        return redirect()->route('checkout.billing')->with('success', 'Shipping info saved.');
    }



    public function showBillingForm()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $total = $cart->items->sum(fn($item) => $item->price * $item->quantity);

        return view('pages.checkout.billing-details', [
            'cart' => $cart,
            'items' => $cart->items,
            'total' => $total,
        ]);
    }

    public function storeBillingDetails(Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
            'account_holder_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'expiry_year' => 'nullable|string',
            'expiry_month' => 'nullable|string',
            'cvc' => 'nullable|string',
        ]);

        $user = Auth::user();

        // ✅ Get same order number from session
        $orderNumber = session('current_order_number', strtoupper(\Illuminate\Support\Str::random(10)));

        $billing = BillingDetail::create([
            'user_id' => $user->id,
            'payment_method' => $request->payment_method,
            'account_holder_name' => $request->account_holder_name,
            'account_number' => $request->account_number,
            'expiry_year' => $request->expiry_year,
            'expiry_month' => $request->expiry_month,
            'cvc' => $request->cvc,
            'order_number' => $orderNumber,
            'order_status' => 'Pending',
            'expected_delivery_date' => \Carbon\Carbon::now()->addDays(7),
        ]);

        return redirect()->route('order.confirmation', ['id' => $billing->id]);
    }


    public function showOrderConfirmation($id)
{
    $billing = BillingDetail::findOrFail($id);

    return view('pages.checkout.order-confirmation', compact('billing'));
}

}


