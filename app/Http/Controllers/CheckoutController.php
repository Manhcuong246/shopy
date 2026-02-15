<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }
        $ids = array_keys($cart);
        $products = Product::whereIn('id', $ids)->get()->keyBy('id');
        $items = [];
        $subtotal = 0;
        foreach ($cart as $id => $qty) {
            $product = $products->get($id);
            if (!$product) {
                continue;
            }
            $price = $product->display_price;
            $items[] = (object) [
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $price * $qty,
            ];
            $subtotal += $price * $qty;
        }
        $shippingFee = 30000;
        $total = $subtotal + $shippingFee;

        $user = auth()->user();

        return view('checkout.index', compact('items', 'subtotal', 'shippingFee', 'total', 'user'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_address' => ['required', 'string'],
            'note' => ['nullable', 'string'],
        ], [
            'customer_name.required' => 'Vui lòng nhập họ tên.',
            'customer_email.required' => 'Vui lòng nhập email.',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại.',
            'customer_address.required' => 'Vui lòng nhập địa chỉ.',
        ]);

        $ids = array_keys($cart);
        $products = Product::whereIn('id', $ids)->get()->keyBy('id');
        $subtotal = 0;
        $orderItems = [];
        foreach ($cart as $id => $qty) {
            $product = $products->get($id);
            if (!$product) {
                continue;
            }
            $price = $product->display_price;
            $subtotal += $price * $qty;
            $orderItems[] = [
                'product' => $product,
                'quantity' => $qty,
                'price' => $price,
            ];
        }
        $shippingFee = 30000;
        $total = $subtotal + $shippingFee;

        $order = Order::create([
            'code' => Order::generateCode(),
            'user_id' => auth()->id(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'note' => $validated['note'] ?? null,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'cod',
        ]);

        foreach ($orderItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'product_sku' => $item['product']->sku,
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['price'] * $item['quantity'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)->with('success', 'Đặt hàng thành công.');
    }
}
