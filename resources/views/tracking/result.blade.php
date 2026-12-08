
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Status Pesanan - Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a href="{{ route('products.index') }}"
           class="navbar-brand fw-bold text-warning">
            🥟 Dimsum Maknyus
        </a>

        <a href="{{ route('tracking.index') }}"
           class="btn btn-outline-warning">
            Lacak Pesanan Lain
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">

                <div class="text-center mb-4">

                    <div style="font-size: 60px;">
                        @if ($order->status === 'completed')
                            🎉
                        @elseif ($order->status === 'cancelled')
                            ❌
                        @elseif ($order->status === 'processing')
                            🍳
                        @else
                            📋
                        @endif
                    </div>

                    <h2 class="fw-bold">
                        Status Pesanan Kamu
                    </h2>

                    <p class="text-muted">
                        Kode Pesanan:
                        <strong>{{ $order->order_code }}</strong>
                    </p>

                </div>

                {{-- Status Pesanan --}}
                @if ($order->status === 'cancelled')

                    <div class="alert alert-danger text-center">
                        <h5 class="fw-bold mb-1">
                            Pesanan Dibatalkan
                        </h5>

                        <p class="mb-0">
                            Pesanan ini telah dibatalkan.
                            Silakan hubungi pihak Dimsum Maknyus
                            jika membutuhkan informasi lebih lanjut.
                        </p>
                    </div>

                @else

                    <div class="card bg-light border-0 rounded-4 p-3 mb-4">

                        <div class="row text-center g-2">

                            {{-- Pending --}}
                            <div class="col-4">
                                <div style="font-size: 35px;">
                                    📋
                                </div>

                                <div class="fw-semibold">
                                    Menunggu
                                </div>

                                @if (in_array($order->status, [
                                    'pending',
                                    'processing',
                                    'completed'
                                ]))
                                    <span class="badge bg-success">
                                        ✓
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        -
                                    </span>
                                @endif
                            </div>

                            {{-- Processing --}}
                            <div class="col-4">
                                <div style="font-size: 35px;">
                                    🍳
                                </div>

                                <div class="fw-semibold">
                                    Diproses
                                </div>

                                @if (in_array($order->status, [
                                    'processing',
                                    'completed'
                                ]))
                                    <span class="badge bg-success">
                                        ✓
                                    </span>
                                @elseif ($order->status === 'pending')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>
                                @endif
                            </div>

                            {{-- Completed --}}
                            <div class="col-4">
                                <div style="font-size: 35px;">
                                    🎉
                                </div>

                                <div class="fw-semibold">
                                    Selesai
                                </div>

                                @if ($order->status === 'completed')
                                    <span class="badge bg-success">
                                        ✓
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Menunggu
                                    </span>
                                @endif
                            </div>

                        </div>

                    </div>

                @endif

                {{-- Status terkini --}}
                <div class="text-center mb-4">

                    <h5>Status Saat Ini</h5>

                    @if ($order->status === 'pending')
                        <span class="badge bg-warning text-dark fs-6">
                            Pending - Menunggu Kasir
                        </span>

                    @elseif ($order->status === 'processing')
                        <span class="badge bg-primary fs-6">
                            Diproses - Dimsum Sedang Disiapkan
                        </span>

                    @elseif ($order->status === 'completed')
                        <span class="badge bg-success fs-6">
                            Selesai - Pesanan Sudah Selesai
                        </span>

                    @else
                        <span class="badge bg-danger fs-6">
                            Dibatalkan
                        </span>
                    @endif

                </div>

                <hr>

                {{-- Detail Produk --}}
                <h5 class="fw-bold mb-3">
                    Detail Pesanan
                </h5>

                @foreach ($order->items as $item)

                    <div class="d-flex justify-content-between mb-3">

                        <div>
                            <strong>
                                {{ $item->product_name }}
                            </strong>

                            <div class="text-muted small">
                                {{ $item->quantity }} x
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="fw-bold">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>

                    </div>

                @endforeach

                <hr>

                <div class="d-flex justify-content-between fs-5">

                    <strong>Total Pembayaran</strong>

                    <strong class="text-danger">
                        Rp{{ number_format($order->total, 0, ',', '.') }}
                    </strong>

                </div>

                <div class="mt-3">
                    <strong>Metode Pembayaran:</strong>

                    {{ $order->payment_method === 'cash'
                        ? 'Tunai (COD)'
                        : 'Transfer Bank' }}
                </div>

                <div class="mt-2">
                    <strong>Status Pembayaran:</strong>

                    @if ($order->payment_status === 'paid')
                        <span class="badge bg-success">
                            Sudah Dibayar
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            Belum Dibayar
                        </span>
                    @endif
                </div>

                <div class="text-center mt-4">

                    <a href="{{ route('products.index') }}"
                       class="btn btn-order">
                        🥟 Kembali ke Menu
                    </a>

                </div>

            </div>

        </div>
    </div>

</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
