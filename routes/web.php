<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AuthController;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Exports\SalesReportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductSalesExport;
use App\Http\Controllers\AdminProductController;


// Halaman pertama website langsung login
Route::redirect('/', '/login');

// Beranda pelanggan tanpa login
Route::get('/beranda', [HomeController::class, 'index'])
    ->name('home');
    // Login dan Logout
Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Katalog Produk
Route::get('/menu', [ProductController::class, 'index'])
    ->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])
    ->name('products.show');
Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/keranjang/update/{product}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/keranjang/hapus/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');
Route::get('/pesanan/{order_code}', [CheckoutController::class, 'show'])
    ->name('checkout.confirmation');

    // Dashboard Kasir/Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
Route::resource('/admin/produk', AdminProductController::class)
        ->names('admin.products');

Route::get('/admin/produk/{produk}/stok', [AdminProductController::class, 'stock'])
    ->name('admin.products.stock');

Route::patch('/admin/produk/{produk}/stok', [AdminProductController::class, 'updateStock'])
    ->name('admin.products.stock.update');
Route::get('/admin/pesanan/export', [AdminController::class, 'export'])
    ->name('admin.order.export');      
Route::get('/admin/pesanan/{order}', [AdminController::class, 'show'])
    ->name('admin.order.show');
Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');
Route::get('/admin/pesanan/{order}/invoice', [AdminController::class, 'invoice'])
    ->name('admin.order.invoice');
Route::patch('/admin/pesanan/{order}/status', [AdminController::class, 'updateStatus'])
        ->name('admin.order.status');
Route::patch('/admin/pesanan/{order}/pembayaran', [AdminController::class, 'updatePayment'])
        ->name('admin.order.payment');
});

Route::middleware(['auth', 'role:director'])->group(function () {
Route::get('/direktur/export-produk', function (Request $request) {

    $startDate = $request->start_date;
    $endDate = $request->end_date;

    return Excel::download(
        new ProductSalesExport($startDate, $endDate),
        'laporan-penjualan-produk-dimsum.xlsx'
    );

})->name('director.export.products');    
Route::get('/direktur/export-excel', function (Request $request) {

    $startDate = $request->start_date;
    $endDate = $request->end_date;

    return Excel::download(
        new SalesReportExport($startDate, $endDate),
        'laporan-penjualan-dimsum.xlsx'
    );

})->name('director.export');    

Route::get('/direktur', function (Request $request) {

        $totalOrders = Order::count();

        $paidOrders = Order::where('payment_status', 'paid')->count();

        $totalRevenue = Order::where('payment_status', 'paid')
            ->sum('total');
            

        // Grafik penjualan 7 hari terakhir
        $sales = Order::where('payment_status', 'paid')
            ->whereDate('created_at', '>=', now()->subDays(6)->toDateString())
            ->selectRaw('DATE(created_at) as tanggal, SUM(total) as omzet')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $salesLabels = [];
        $salesData = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->format('Y-m-d');

            $salesLabels[] = now()->subDays($i)->format('d M');

            $omzet = $sales->firstWhere('tanggal', $tanggal);

            $salesData[] = $omzet ? (float) $omzet->omzet : 0;
        }
        // Pesanan terbaru
$latestOrders = Order::latest()
    ->take(5)
    ->get();
    // Filter laporan berdasarkan tanggal
$startDate = $request->input('start_date');
$endDate = $request->input('end_date');

$reportQuery = Order::where('payment_status', 'paid');

if ($startDate && $endDate) {
    $reportQuery->whereBetween('created_at', [
        $startDate . ' 00:00:00',
        $endDate . ' 23:59:59'
    ]);
}

$reportRevenue = $reportQuery->sum('total');
$reportOrders = $reportQuery->count();

// Laporan penjualan per produk
$productSalesQuery = Order::where('orders.payment_status', 'paid')
    ->join('order_items', 'orders.id', '=', 'order_items.order_id')
    ->selectRaw('
        order_items.product_name as product_name,
        SUM(order_items.quantity) as total_quantity,
        SUM(order_items.subtotal) as total_revenue
    ')
    ->groupBy('order_items.product_name')
    ->orderByDesc('total_quantity');

if ($startDate && $endDate) {
    $productSalesQuery->whereBetween('orders.created_at', [
        $startDate . ' 00:00:00',
        $endDate . ' 23:59:59'
    ]);
}

$productSales = $productSalesQuery->get();

    return view('director.dashboard', compact(
    'totalOrders',
    'paidOrders',
    'totalRevenue',
    'salesLabels',
    'salesData',
    'latestOrders',
    'startDate',
    'endDate',
    'reportRevenue',
    'reportOrders',
    'productSales'
    
));


    })->name('director.dashboard');

});
    // Pelacakan pesanan pelanggan
Route::get('/lacak-pesanan', [TrackingController::class, 'index'])
    ->name('tracking.index');
Route::post('/lacak-pesanan', [TrackingController::class, 'search'])
    ->name('tracking.search');

Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');