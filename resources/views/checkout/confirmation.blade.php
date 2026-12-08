
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Konfirmasi Pesanan - Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a href="{{ route('products.index') }}"
           class="navbar-brand fw-bold">
                <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span>
        </a>
    </div>
</nav>

<div class="container py-4 mb-5">

    <div class="card shadow-sm border-0 rounded-4 p-4 p-md-5">

        <div class="text-center mb-4">
            <div style="font-size: 70px;">🎉</div>

            <h2 class="fw-bold text-success">
                Pesanan Berhasil!
            </h2>

            <p class="text-muted">
                Terima kasih sudah memesan Dimsum Maknyus.
            </p>
        </div>

        <div class="alert alert-success text-center">
            <div class="small">Kode Pesanan Kamu</div>

            <h3 class="fw-bold mb-0">
                {{ $order->order_code }}
            </h3>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">Informasi Pelanggan</h5>

        <div class="mb-2">
            <strong>Nama:</strong>
            {{ $order->customer_name }}
        </div>

        <div class="mb-2">
            <strong>WhatsApp:</strong>
            {{ $order->whatsapp }}
        </div>

        <div class="mb-2">
            <strong>Alamat:</strong>
            {{ $order->address }}
        </div>

        <div class="mb-2">
            <strong>Metode Pembayaran:</strong>
            {{ $order->payment_method === 'cash' ? 'Tunai (COD)' : 'Transfer Bank' }}
        </div>

        @if ($order->notes)
            <div class="mb-2">
                <strong>Catatan:</strong>
                {{ $order->notes }}
            </div>
        @endif

        <hr>

        <h5 class="fw-bold mb-3">Detail Pesanan</h5>

        @foreach ($order->items as $item)
            <div class="d-flex justify-content-between align-items-start mb-3">

                <div>
                    <strong>{{ $item->product_name }}</strong>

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

        <div class="mt-4">
            <strong>Status Pesanan:</strong>

            <span class="badge bg-warning text-dark">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <div class="mt-2">
            <strong>Status Pembayaran:</strong>

            <span class="badge bg-secondary">
                {{ ucfirst($order->payment_status) }}
            </span>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('products.index') }}"
               class="btn btn-order">
                🥟 Kembali ke Menu
            </a>
        </div>

    </div>

</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
