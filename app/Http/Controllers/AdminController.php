<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AdminOrdersExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{

public function index(Request $request)
{
    // Ringkasan dashboard
    $totalOrders = Order::count();

    $pendingOrders = Order::where('status', 'pending')->count();

    $paidOrders = Order::where('payment_status', 'paid')->count();

    $totalRevenue = Order::where('payment_status', 'paid')
        ->sum('total');

    // Query riwayat pesanan
    $query = Order::with('items')->latest();

    // Filter pencarian
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('order_code', 'like', "%{$search}%")
                ->orWhere('customer_name', 'like', "%{$search}%")
                ->orWhere('whatsapp', 'like', "%{$search}%");
        });
    }

    // Filter tanggal awal
    if ($request->filled('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }

    // Filter tanggal akhir
    if ($request->filled('end_date')) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }

    // Filter status pesanan
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter pembayaran
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    // Pagination
    $orders = $query->paginate(10)->withQueryString();

    return view('admin.dashboard', compact(
        'totalOrders',
        'pendingOrders',
        'paidOrders',
        'totalRevenue',
        'orders'
    ));
}

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,paid',
        ]);

        $order->update([
            'payment_status' => $request->payment_status,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }
    public function show(Order $order)
{
    $order->load('items');

    return view('admin.orders.show', compact('order'));
}

public function invoice(Order $order)
{
    $order->load('items');

    $pdf = Pdf::loadView('admin.orders.invoice', compact('order'));

    $pdf->setPaper('A4', 'portrait');

    return $pdf->download('Invoice-' . $order->order_code . '.pdf');
}

public function export(Request $request)
{
    $filters = $request->only([
        'search',
        'start_date',
        'end_date',
        'status',
        'payment_status',
    ]);

    return Excel::download(
        new AdminOrdersExport($filters),
        'riwayat-pesanan-dimsum.xlsx'
    );
}

}
