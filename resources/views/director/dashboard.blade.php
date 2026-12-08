
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Direktur - Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container-fluid px-4">

        <span class="navbar-brand fw-bold text-warning">
                <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span> | Direktur
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-outline-danger">
                Logout
            </button>
        </form>

    </div>
</nav>

<div class="container py-4">

    <h2 class="fw-bold">Dashboard Direktur</h2>

    <p class="text-muted">
        Ringkasan performa bisnis Dimsum Maknyus.
    </p>

    <div class="row g-3 mt-3">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <div class="text-muted">Total Pesanan</div>

                <h2 class="fw-bold">
                    {{ $totalOrders }}
                </h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <div class="text-muted">Pesanan Dibayar</div>

                <h2 class="fw-bold text-success">
                    {{ $paidOrders }}
                </h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-4">
                <div class="text-muted">Total Omzet</div>

                <h2 class="fw-bold text-danger">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </h2>
            </div>
        </div>

<div style="margin-top: 30px; padding: 25px; background: white; border-radius: 12px;">

    <h2>Filter Laporan Penjualan</h2>

    <form action="{{ route('director.dashboard') }}" method="GET"
          style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 20px;">

        <div>
            <label>Tanggal Awal</label>
            <input type="date" name="start_date"
                   value="{{ $startDate }}"
                   required
                   style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div>
            <label>Tanggal Akhir</label>
            <input type="date" name="end_date"
                   value="{{ $endDate }}"
                   required
                   style="padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <button type="submit"
                style="background: #f5b400; color: white; border: none;
                       padding: 10px 20px; border-radius: 6px; cursor: pointer;">
            Filter
        </button>
        
<a href="{{ route('director.export', [
    'start_date' => $startDate,
    'end_date' => $endDate
]) }}"
   style="background: #198754; color: white; padding: 10px 20px;
          border-radius: 6px; text-decoration: none;">
    Export Excel
</a>

        <a href="{{ route('director.dashboard') }}"
           style="background: #6c757d; color: white; padding: 10px 20px;
                  border-radius: 6px; text-decoration: none;">
            Reset
        </a>

    </form>

    <div style="display: flex; gap: 20px; margin-top: 25px; flex-wrap: wrap;">

        <div style="background: #fff8e1; padding: 20px; border-radius: 10px; flex: 1;">
            <h3>Pesanan Dibayar</h3>
            <h2>{{ $reportOrders }}</h2>
        </div>

        <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; flex: 1;">
            <h3>Omzet Periode</h3>
            <h2>Rp{{ number_format($reportRevenue, 0, ',', '.') }}</h2>
        </div>

    </div>

</div>
<div class="card" style="margin-top: 30px; padding: 25px; background: white; border-radius: 12px;">

    <h2>Grafik Penjualan 7 Hari Terakhir</h2>

    <canvas id="salesChart"></canvas>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const salesLabels = @json($salesLabels);
    const salesData = @json($salesData);

    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: salesLabels,

            datasets: [{
                label: 'Omzet Penjualan (Rp)',
                data: salesData,
                borderColor: '#f5b400',
                backgroundColor: 'rgba(245, 180, 0, 0.2)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
    </div>
<div style="margin-top: 30px; padding: 25px; background: white; border-radius: 12px;">

    <h2>Pesanan Terbaru</h2>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">

            <thead>
                <tr style="background: #fff3cd;">
                    <th style="padding: 12px; text-align: left;">Kode Pesanan</th>
                    <th style="padding: 12px; text-align: left;">Nama Pelanggan</th>
                    <th style="padding: 12px; text-align: left;">Total</th>
                    <th style="padding: 12px; text-align: left;">Status Pesanan</th>
                    <th style="padding: 12px; text-align: left;">Status Pembayaran</th>
                    <th style="padding: 12px; text-align: left;">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($latestOrders as $order)
                    <tr style="border-bottom: 1px solid #eee;">

                        <td style="padding: 12px;">
                            {{ $order->order_code }}
                        </td>

                        <td style="padding: 12px;">
                            {{ $order->customer_name }}
                        </td>

                        <td style="padding: 12px;">
                            Rp{{ number_format($order->total, 0, ',', '.') }}
                        </td>

                        <td style="padding: 12px;">
                            {{ ucfirst($order->status) }}
                        </td>

                        <td style="padding: 12px;">
                            {{ ucfirst($order->payment_status) }}
                        </td>

                        <td style="padding: 12px;">
                            {{ $order->created_at->format('d/m/Y') }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 15px; text-align: center;">
                            Belum ada pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

<div style="margin-top: 30px; padding: 25px; background: white; border-radius: 12px;">

    <h2>📊 Laporan Penjualan Per Produk</h2>
    <p>Ringkasan produk dimsum yang telah dibayar.</p>

    <div style="overflow-x: auto;">

<a href="{{ route('director.export.products', [
    'start_date' => $startDate,
    'end_date' => $endDate
]) }}"
   style="display: inline-block;
          background: #198754;
          color: white;
          padding: 10px 20px;
          border-radius: 6px;
          text-decoration: none;
          margin-bottom: 20px;">
    📥 Export Excel Produk
</a>

        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">

            <thead>
                <tr style="background: #fff3cd;">
                    <th style="padding: 12px; text-align: left;">No</th>
                    <th style="padding: 12px; text-align: left;">Nama Produk</th>
                    <th style="padding: 12px; text-align: center;">Jumlah Terjual</th>
                    <th style="padding: 12px; text-align: left;">Total Omzet</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($productSales as $product)
                    <tr style="border-bottom: 1px solid #eee;">

                        <td style="padding: 12px;">
                            {{ $loop->iteration }}
                        </td>

                        <td style="padding: 12px;">
                            {{ $product->product_name }}
                        </td>

                        <td style="padding: 12px; text-align: center;">
                            {{ $product->total_quantity }} pcs
                        </td>

                        <td style="padding: 12px;">
                            Rp{{ number_format($product->total_revenue, 0, ',', '.') }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 15px; text-align: center;">
                            Belum ada produk yang terjual dan dibayar.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
</div>
</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
