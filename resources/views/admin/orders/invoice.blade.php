<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Invoice {{ $order->order_code }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #d97706;
            margin-bottom: 5px;
        }

        .header p {
            margin: 3px;
        }

        .invoice-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 6px;
            vertical-align: top;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
        }

        .product-table th {
            background: #fef3c7;
            color: #92400e;
        }

        .product-table th,
        .product-table td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .text-right {
            text-align: right;
        }

        .total {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: #b91c1c;
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            border-top: 1px dashed #aaa;
            padding-top: 15px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>DIMS﻿UM MAKNYUS</h1>
        <p>Website Pemesanan Dimsum</p>
        <p>Terima kasih telah memesan di Dimsum Maknyus</p>
    </div>

    <div class="invoice-title">
        NOTA / INVOICE PESANAN
    </div>

    <table class="info-table">
        <tr>
            <td width="20%"><strong>Kode Pesanan</strong></td>
            <td width="30%">: {{ $order->order_code }}</td>

            <td width="20%"><strong>Tanggal</strong></td>
            <td width="30%">: {{ $order->created_at->format('d/m/Y H:i') }}</td>
        </tr>

        <tr>
            <td><strong>Pelanggan</strong></td>
            <td>: {{ $order->customer_name }}</td>

            <td><strong>WhatsApp</strong></td>
            <td>: {{ $order->whatsapp }}</td>
        </tr>

        <tr>
            <td><strong>Alamat</strong></td>
            <td colspan="3">: {{ $order->address }}</td>
        </tr>

        <tr>
            <td><strong>Pembayaran</strong></td>
            <td>: {{ $order->payment_method === 'cash' ? 'COD / Tunai' : 'Transfer Bank' }}</td>

            <td><strong>Status</strong></td>
            <td>: {{ ucfirst($order->payment_status) }}</td>
        </tr>
    </table>

    <table class="product-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Nama Produk</th>
                <th width="20%">Harga</th>
                <th width="10%">Jumlah</th>
                <th width="30%">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->product_name }}</td>

                    <td class="text-right">
                        Rp{{ number_format($item->price, 0, ',', '.') }}
                    </td>

                    <td>{{ $item->quantity }}</td>

                    <td class="text-right">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        TOTAL PEMBAYARAN:
        Rp{{ number_format($order->total, 0, ',', '.') }}
    </div>

    <div class="footer">
        <strong>Dimsum Maknyus</strong>
        <p>Enak, Hangat, dan Bikin Nagih!</p>
        <p>Semoga Anda puas dengan pesanan kami ❤️</p>
    </div>

</body>
</html>