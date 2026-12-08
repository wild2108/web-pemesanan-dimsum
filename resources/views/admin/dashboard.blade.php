
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container-fluid px-4">
        <a href="{{ route('admin.dashboard') }}"
           class="navbar-brand fw-bold text-warning">
                <img src="{{ asset('images/logo-dimsum.jpeg') }}"
         alt="Logo Dimsum Maknyus"
         style="width: 45px; height: 45px; object-fit: contain;">

    <span class="ms-2 fw-bold" style="color: #9a3412;">
        Dimsum Maknyus
    </span> | Admin
        </a>

        <form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-outline-danger">
        Logout
    </button>
</form>
    </div>
</nav>

<div class="container-fluid px-4 py-4">

    <h2 class="fw-bold mb-1">Dashboard Kasir/Admin</h2>

    
<p class="text-muted mb-3">
    Kelola pesanan dan pembayaran pelanggan.
</p>

<div class="d-flex flex-wrap gap-2 mb-4">

    <a href="{{ route('admin.products.index') }}"
       class="btn btn-warning fw-bold px-4 py-2">
        📦 Kelola Produk
    </a>

    <a href="{{ route('admin.products.create') }}"
       class="btn btn-outline-warning fw-bold px-4 py-2">
        ➕ Tambah Produk
    </a>

</div>


    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted">Total Pesanan</div>
                <h2 class="fw-bold">{{ $totalOrders }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted">Pesanan Pending</div>
                <h2 class="fw-bold text-warning">{{ $pendingOrders }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted">Pesanan Dibayar</div>
                <h2 class="fw-bold text-success">{{ $paidOrders }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3">
                <div class="text-muted">Total Omzet</div>
                <h2 class="fw-bold text-danger">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </h2>
            </div>
        </div>

    </div>

    {{-- Tabel Pesanan --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Pesanan Pelanggan</h5>
        </div>

        <div class="card-body">

{{-- Form Filter Riwayat Pesanan --}}
<form action="{{ route('admin.dashboard') }}"
      method="GET"
      class="row g-3 mb-4">

    <div class="col-md-3">
        <label class="form-label fw-bold">Cari Pesanan</label>

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Kode, nama, WhatsApp..."
               value="{{ request('search') }}">
    </div>

    <div class="col-md-2">
        <label class="form-label fw-bold">Tanggal Awal</label>

        <input type="date"
               name="start_date"
               class="form-control"
               value="{{ request('start_date') }}">
    </div>

    <div class="col-md-2">
        <label class="form-label fw-bold">Tanggal Akhir</label>

        <input type="date"
               name="end_date"
               class="form-control"
               value="{{ request('end_date') }}">
    </div>

    <div class="col-md-2">
        <label class="form-label fw-bold">Status Pesanan</label>

        <select name="status" class="form-select">
            <option value="">Semua Status</option>

            <option value="pending" @selected(request('status') === 'pending')>
                Pending
            </option>

            <option value="processing" @selected(request('status') === 'processing')>
                Diproses
            </option>

            <option value="completed" @selected(request('status') === 'completed')>
                Selesai
            </option>

            <option value="cancelled" @selected(request('status') === 'cancelled')>
                Dibatalkan
            </option>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label fw-bold">Pembayaran</label>

        <select name="payment_status" class="form-select">
            <option value="">Semua Pembayaran</option>

            <option value="paid" @selected(request('payment_status') === 'paid')>
                Paid
            </option>

            <option value="unpaid" @selected(request('payment_status') === 'unpaid')>
                Unpaid
            </option>
        </select>
    </div>

    <div class="col-md-1 d-flex align-items-end">
        <button type="submit" class="btn btn-warning w-100">
            Cari
        </button>
    </div>

    <div class="col-12">
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-secondary btn-sm">
            Reset Filter
        </a>
    </div>

<a href="{{ route('admin.order.export', request()->query()) }}"
   class="btn btn-success btn-sm">
    📊 Export Excel
</a>

</form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-warning">
                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>WhatsApp</th>
                            <th>Produk</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Ubah Status</th>
                            <th>Konfirmasi Bayar</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse ($orders as $order)

                        <tr>
                            <td>{{ $orders->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $order->order_code }}</strong>
                                <td>
    <a href="{{ route('admin.order.show', $order->id) }}"
       class="btn btn-sm btn-info text-white">
        Detail
    </a>
</td>
                                <div class="small text-muted">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            <td>
                                {{ $order->customer_name }}
                                <div class="small text-muted">
                                    {{ $order->address }}
                                </div>
                            </td>

                            <td>{{ $order->whatsapp }}</td>

                            <td>
                                @foreach ($order->items as $item)
                                    <div class="small">
                                        {{ $item->product_name }}
                                        ({{ $item->quantity }}x)
                                    </div>
                                @endforeach
                            </td>

                            <td class="fw-bold">
                                Rp{{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $order->payment_method === 'cash'
                                    ? 'COD'
                                    : 'Transfer Bank' }}

                                <div>
                                    @if ($order->payment_status === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-secondary">Unpaid</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                @if ($order->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif ($order->status === 'processing')
                                    <span class="badge bg-primary">Diproses</span>
                                @elseif ($order->status === 'completed')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>

                            <td>
                                <form action="{{ route('admin.order.status', $order->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status"
                                            class="form-select form-select-sm mb-2">
                                        <option value="pending"
                                            @selected($order->status === 'pending')>
                                            Pending
                                        </option>

                                        <option value="processing"
                                            @selected($order->status === 'processing')>
                                            Diproses
                                        </option>

                                        <option value="completed"
                                            @selected($order->status === 'completed')>
                                            Selesai
                                        </option>

                                        <option value="cancelled"
                                            @selected($order->status === 'cancelled')>
                                            Dibatalkan
                                        </option>
                                    </select>

                                    <button type="submit"
                                            class="btn btn-sm btn-warning w-100">
                                        Simpan
                                    </button>
                                </form>
                            </td>

                            <td>
                                <form action="{{ route('admin.order.payment', $order->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="payment_status"
                                            class="form-select form-select-sm mb-2">
                                        <option value="unpaid"
                                            @selected($order->payment_status === 'unpaid')>
                                            Unpaid
                                        </option>

                                        <option value="paid"
                                            @selected($order->payment_status === 'paid')>
                                            Paid
                                        </option>
                                    </select>

                                    <button type="submit"
                                            class="btn btn-sm btn-success w-100">
                                        Simpan
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="text-center py-4">
                                Belum ada pesanan pelanggan.
                            </td>
                        </tr>
                        

                    @endforelse

                    </tbody>

                </table>
            </div>

            {{ $orders->links('pagination::bootstrap-5') }}

        </div>
    </div>

</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
