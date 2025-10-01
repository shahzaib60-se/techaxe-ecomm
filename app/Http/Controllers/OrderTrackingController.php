<?php

namespace App\Http\Controllers;

use App\Models\BillingDetail;
use App\Models\ShippingDetail;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index()
    {
        return view('pages.checkout.track-order');
    }

    public function search(Request $request)
    {
        $orderNumber = $request->input('order_number');

        $billing = BillingDetail::where('order_number', $orderNumber)->first();

        if (!$billing) {
            return back()->with('error', 'Order not found');
        }

        $shipping = ShippingDetail::where('order_number', $orderNumber)->first();

        if (!$shipping) {
            return back()->with('error', 'Shipping information not found for this order');
        }

        $cartItems = $shipping->cart_items;

        return view('pages.checkout.track-order', [
            'billing' => $billing,
            'shipping' => $shipping,
            'cartItems' => $cartItems,
        ]);
    }

}
