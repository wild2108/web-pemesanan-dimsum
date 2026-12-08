
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Dimsum</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a href="{{ route('products.index') }}" class="navbar-brand fw-bold">
                <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span>
        </a>
    </div>
</nav>

<div class="container mb-5">
    <h2 class="mb-4">Checkout Pesanan</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-7">
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Data Pelanggan</h5>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text"
                               name="customer_name"
                               class="form-control"
                               value="{{ old('customer_name') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text"
                               name="whatsapp"
                               class="form-control"
                               placeholder="Contoh: 081234567890"
                               value="{{ old('whatsapp') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea name="address"
                                  class="form-control"
                                  rows="3"
                                  required>{{ old('address') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method"
                                class="form-select"
                                required>
                            <option value="">Pilih Pembayaran</option>
                            <option value="cash">Bayar Tunai (COD)</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Catatan Pesanan (Opsional)
                        </label>
                        <textarea name="notes"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Contoh: jangan terlalu pedas">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-order w-100">
                        Buat Pesanan
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-4">
                <h5 class="mb-3">Ringkasan Pesanan</h5>

                @foreach ($items as $item)
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <strong>{{ $item['product']->name }}</strong>
                            <div class="text-muted">
                                {{ $item['quantity'] }} x
                                Rp{{ number_format($item['product']->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="fw-bold">
                            Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <hr>

                <div class="d-flex justify-content-between">
                    <strong>Total Pembayaran</strong>
                    <strong class="text-danger">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
