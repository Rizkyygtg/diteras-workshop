<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class TransactionExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithEvents
{
    protected $from, $to;
    protected $mergeCells = [];

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $transactions = Transaction::with(['details.menu'])
            ->whereDate('created_at', '>=', $this->from)
            ->whereDate('created_at', '<=', $this->to)
            ->orderBy('created_at', 'asc')
            ->get();

        $exportData = collect();
        $grandTotalKeseluruhan = 0;

        $currentRow = 2; // Baris 1 dipakai untuk Headings

        foreach ($transactions as $trx) {
            $grandTotalKeseluruhan += $trx->total_price_final;
            $detailCount = $trx->details->count();
            $startRow = $currentRow;

            if ($detailCount > 0) {
                foreach ($trx->details as $index => $detail) {
                    $exportData->push([
                        'ID Transaksi'     => $index === 0 ? $trx->id : '',
                        'Tanggal'          => $index === 0 ? ($trx->created_at ? Carbon::parse($trx->created_at)->format('Y-m-d H:i:s') : '-') : '',
                        'Customer Name'    => $index === 0 ? ($trx->customer_name ?? 'Guest') : '',
                        'Tipe Pesanan'     => $index === 0 ? ucfirst($trx->tipe_pesanan) : '',
                        'Tipe Pembayaran'  => $index === 0 ? strtoupper($trx->payment_type ?? '-') : '',
                        'Nama Produk'      => $detail->menu ? $detail->menu->name : 'Produk Dihapus',
                        'Harga Produk'     => $detail->menu ? $detail->menu->harga_jual : 0, // Kolom Baru
                        'Qty'              => $detail->qty,
                        'Sub Total Produk' => $detail->sub_total,
                        'Biaya Layanan'    => $index === 0 ? $trx->biaya_layanan : '',
                        'Biaya Kurir'      => $index === 0 ? $trx->biaya_kurir : '',
                        'Biaya Takeaway'   => $index === 0 ? $trx->biaya_takeaway : '',
                        'Total Transaksi'  => $index === 0 ? $trx->total_price_final : '',
                        'Status'           => $index === 0 ? ucfirst($trx->status) : '',
                    ]);
                    $currentRow++;
                }
            } else {
                $exportData->push([
                    'ID Transaksi'     => $trx->id,
                    'Tanggal'          => $trx->created_at ? Carbon::parse($trx->created_at)->format('Y-m-d H:i:s') : '-',
                    'Customer Name'    => $trx->customer_name ?? 'Guest',
                    'Tipe Pesanan'     => ucfirst($trx->tipe_pesanan),
                    'Tipe Pembayaran'  => strtoupper($trx->payment_type ?? '-'),
                    'Nama Produk'      => '-',
                    'Harga Produk'     => 0, // Kolom Baru
                    'Qty'              => 0,
                    'Sub Total Produk' => 0,
                    'Biaya Layanan'    => $trx->biaya_layanan,
                    'Biaya Kurir'      => $trx->biaya_kurir,
                    'Biaya Takeaway'   => $trx->biaya_takeaway,
                    'Total Transaksi'  => $trx->total_price_final,
                    'Status'           => ucfirst($trx->status),
                ]);
                $currentRow++;
            }

            if ($detailCount > 1) {
                $endRow = $currentRow - 1;

                // Urutan Kolom Baru:
                // A=ID, B=Tanggal, C=Customer, D=Tipe Pesanan, E=Tipe Bayar
                // F=Nama Produk, G=Harga Produk, H=Qty, I=Sub Total (Tidak di-merge)
                // J=Biaya Layanan, K=Biaya Kurir, L=Takeaway, M=Total, N=Status
                $columnsToMerge = ['A', 'B', 'C', 'D', 'E', 'J', 'K', 'L', 'M', 'N'];

                foreach ($columnsToMerge as $col) {
                    $this->mergeCells[] = $col . $startRow . ':' . $col . $endRow;
                }
            }
        }

        // Baris kosong (sekarang 14 kolom)
        $exportData->push(['', '', '', '', '', '', '', '', '', '', '', '', '', '']);
        $currentRow++;

        // Baris Grand Total (sekarang 14 kolom)
        $exportData->push([
            'ID Transaksi'     => 'GRAND TOTAL',
            'Tanggal'          => '',
            'Customer Name'    => '',
            'Tipe Pesanan'     => '',
            'Tipe Pembayaran'  => '',
            'Nama Produk'      => '',
            'Harga Produk'     => '',
            'Qty'              => '',
            'Sub Total Produk' => '',
            'Biaya Layanan'    => '',
            'Biaya Kurir'      => '',
            'Biaya Takeaway'   => '',
            'Total Transaksi'  => $grandTotalKeseluruhan,
            'Status'           => '',
        ]);

        // Merge cell GRAND TOTAL sampai kolom L (Biaya Takeaway)
        // Total Transaksi ada di kolom M
        $this->mergeCells[] = 'A' . $currentRow . ':L' . $currentRow;

        return $exportData;
    }

    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Tanggal',
            'Nama Customer',
            'Tipe Pesanan',
            'Tipe Pembayaran',
            'Nama Produk',
            'Harga Produk', // Kolom Baru
            'Qty',
            'Sub Total Produk',
            'Biaya Layanan',
            'Biaya Kurir',
            'Biaya Takeaway',
            'Total Transaksi',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        return [
            1 => ['font' => ['bold' => true]],
            $lastRow => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                foreach ($this->mergeCells as $range) {
                    $sheet->mergeCells($range);
                    $sheet->getStyle($range)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                }
            },
        ];
    }
}
