<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class SalesReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithEvents
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection(): Enumerable
    {
        $query = Order::where('payment_status', 'paid');

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Kode Pesanan',
            'Nama Pelanggan',
            'WhatsApp',
            'Tanggal Pesanan',
            'Total Omzet (Rp)',
            'Status Pesanan',
            'Status Pembayaran',
        ];
    }

    public function map($order): array
    {
        return [
            $order->order_code,
            $order->customer_name,
            $order->whatsapp,
            $order->created_at->format('d-m-Y H:i'),
            $order->total,
            ucfirst($order->status),
            ucfirst($order->payment_status),
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();

                // Header warna kuning dan tulisan tebal
                $sheet->getStyle('A1:G1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => [
                            'rgb' => '000000',
                        ],
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => [
                            'rgb' => 'FFC107',
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                // Border tabel
                $sheet->getStyle('A1:G' . $lastRow)
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => 'thin',
                                'color' => [
                                    'rgb' => 'D9D9D9',
                                ],
                            ],
                        ],
                    ]);

                // Format angka Rupiah
                if ($lastRow >= 2) {
                    $sheet->getStyle('E2:E' . $lastRow)
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');

                    $sheet->getStyle('E2:E' . $lastRow)
                        ->getAlignment()
                        ->setHorizontal('right');
                }

                // Tinggi header
                $sheet->getRowDimension(1)->setRowHeight(25);

                // Freeze header
                $sheet->freezePane('A2');

                // Aktifkan filter
                $sheet->setAutoFilter('A1:G' . $lastRow);
            },
        ];
    }
}
