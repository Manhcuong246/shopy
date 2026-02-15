<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $ids = array_keys($cart);
        $products = Product::whereIn('id', $ids)->get()->keyBy('id');
        $items = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            $product = $products->get($id);
            if (!$product) {
                continue;
            }
            $price = $product->display_price;
            $subtotal = $price * $qty;
            $total += $subtotal;
            $items[] = (object) [
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $id = (int) $request->product_id;
        $qty = (int) ($request->quantity ?? 1);
        $cart = session()->get('cart', []);
        $cart[$id] = ($cart[$id] ?? 0) + $qty;
        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'count' => array_sum($cart)]);
        }
        return back()->with('success', 'Đã thêm vào giỏ hàng.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);
        $id = (int) $request->product_id;
        $qty = (int) $request->quantity;
        $cart = session()->get('cart', []);
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $qty;
        }
        session()->put('cart', $cart);
        return back()->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function remove(Request $request, int $productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);
        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
