<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_available', true)
            ->get();

        $items = [];
        $total = 0;

        foreach ($products as $product) {
            $quantity = (int) $cart[$product->id];

            $subtotal = $product->price * $quantity;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return view('checkout.index', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
            'address' => 'required|string|max:1000',
            'payment_method' => 'required|in:cash,transfer',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $order = DB::transaction(function () use ($request, $cart) {
            $order = Order::create([
                'order_code' => 'DS-' . strtoupper(Str::random(8)),
                'customer_name' => $request->customer_name,
                'whatsapp' => $request->whatsapp,
                'address' => $request->address,
                'total' => 0,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'notes' => $request->notes,
            ]);

            $total = 0;

            foreach ($cart as $productId => $quantity) {
                $product = Product::where('id', $productId)
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->is_available) {
                    throw new \Exception(
                        'Salah satu produk sudah tidak tersedia.'
                    );
                }

                if ($quantity > $product->stock) {
                    throw new \Exception(
                        'Stok ' . $product->name . ' tidak mencukupi.'
                    );
                }

                $subtotal = $product->price * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $quantity);

                $total += $subtotal;
            }

            $order->update([
                'total' => $total,
            ]);

            return $order;
        });

        session()->forget('cart');

      return redirect()->route('checkout.confirmation', $order->order_code);
    }
    public function show($order_code)
{
    $order = Order::with('items')
        ->where('order_code', $order_code)
        ->firstOrFail();

    return view('checkout.confirmation', compact('order'));
}
}
