<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    // Halaman pencarian kode pesanan
    public function index()
    {
        return view('tracking.index');
    }

    // Mencari pesanan berdasarkan kode
    public function search(Request $request)
    {
        $request->validate([
            'order_code' => 'required|string|max:30',
        ]);

        $orderCode = strtoupper(trim($request->order_code));

        $order = Order::with('items')
            ->where('order_code', $orderCode)
            ->first();

        if (!$order) {
            return redirect()
                ->route('tracking.index')
                ->withInput()
                ->with('error', 'Kode pesanan tidak ditemukan.');
        }

        return view('tracking.result', compact('order'));
    }
}
