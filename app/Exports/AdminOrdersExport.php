<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminOrdersExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $query = Order::with('items')->latest();

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }

        if (!empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['payment_status'])) {
            $query->where('payment_status', $this->filters['payment_status']);
        }

        return $query->get()->map(function ($order) {
            return [
                'Kode Pesanan' => $order->order_code,
                'Nama Pelanggan' => $order->customer_name,
                'WhatsApp' => $order->whatsapp,
                'Alamat' => $order->address,
                'Produk' => $order->items->map(function ($item) {
                    return $item->product_name . ' (' . $item->quantity . 'x)';
                })->implode(', '),
                'Total' => $order->total,
                'Metode Pembayaran' => $order->payment_method === 'cash'
                    ? 'COD / Tunai'
                    : 'Transfer Bank',
                'Status Pembayaran' => ucfirst($order->payment_status),
                'Status Pesanan' => ucfirst($order->status),
                'Tanggal Pesanan' => $order->created_at->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Kode Pesanan',
            'Nama Pelanggan',
            'WhatsApp',
            'Alamat',
            'Produk',
            'Total',
            'Metode Pembayaran',
            'Status Pembayaran',
            'Status Pesanan',
            'Tanggal Pesanan',
        ];
    }

    public function styles(Worksheet $sheet): ?array
{
    return [
        1 => [
            'font' => [
                'bold' => true,
            ],
        ],
    ];
}
}
