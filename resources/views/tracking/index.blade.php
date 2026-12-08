
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lacak Pesanan - Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a href="{{ route('products.index') }}"
           class="navbar-brand d-flex align-items-center ms-auto">

    <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span>
        </a>

        <a href="{{ route('products.index') }}"
           class="btn btn-outline-warning">
            Kembali ke Menu
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">

                <div class="text-center mb-4">
                    <div style="font-size: 65px;">📦</div>

                    <h2 class="fw-bold">
                        Lacak Pesanan
                    </h2>

                    <p class="text-muted">
                        Masukkan kode pesanan untuk mengetahui status
                        pesanan dimsum kamu.
                    </p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('tracking.search') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Kode Pesanan
                        </label>

                        <input type="text"
                               name="order_code"
                               class="form-control form-control-lg text-uppercase"
                               placeholder="Contoh: DS-NEDLZ7QY"
                               value="{{ old('order_code') }}"
                               maxlength="30"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-order btn-lg w-100">
                        🔍 Lacak Pesanan
                    </button>

                </form>

                <div class="text-center mt-4 text-muted small">
                    Kode pesanan bisa ditemukan pada halaman
                    konfirmasi setelah checkout.
                </div>

            </div>

        </div>
    </div>

</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
