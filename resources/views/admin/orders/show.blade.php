<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan - Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}"
           class="navbar-brand fw-bold text-warning">
                <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span> | Admin
        </a>

        <div>
    <a href="{{ route('admin.order.invoice', $order->id) }}"
       class="btn btn-success me-2">
        📄 Download Invoice PDF
    </a>

    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-outline-warning">
        Kembali
    </a>
</div>
    </div>
</nav>

<div class="container py-4">

    <h2 class="fw-bold mb-1">Detail Pesanan</h2>

    <p class="text-muted mb-4">
        Informasi lengkap pesanan pelanggan.
    </p>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Informasi Pelanggan
            </h5>

            <table class="table">
                <tr>
                    <th width="200">Kode Pesanan</th>
                    <td>{{ $order->order_code }}</td>
                </tr>

                <tr>
                    <th>Nama Pelanggan</th>
                    <td>{{ $order->customer_name }}</td>
                </tr>

                <tr>
                    <th>WhatsApp</th>
                    <td>{{ $order->whatsapp }}</td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td>{{ $order->address }}</td>
                </tr>
                 <tr>
    <th>Tanggal Pesanan</th>
    <td>
        {{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
    </td>
</tr>

                <tr>
                    <th>Metode Pembayaran</th>
                    <td>
                        {{ $order->payment_method === 'cash'
                            ? 'COD / Tunai'
                            : 'Transfer Bank' }}
                    </td>
                </tr>

                <tr>
                    <th>Status Pembayaran</th>
                    <td>
                        @if ($order->payment_status === 'paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-secondary">Unpaid</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Status Pesanan</th>
                    <td>{{ ucfirst($order->status) }}</td>
                </tr>

                <tr>
                    <th>Catatan</th>
                    <td>{{ $order->notes ?? '-' }}</td>
                </tr>
            </table>

        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Rincian Produk
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-warning">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->product_name }}</td>

                                <td>
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $item->quantity }}</td>

                                <td>
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">
                                Total Pembayaran
                            </th>

                            <th class="text-danger">
                                Rp{{ number_format($order->total, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
