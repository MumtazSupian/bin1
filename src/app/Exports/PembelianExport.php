<?php

namespace App\Exports;

use App\Models\Pembelian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PembelianExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Pembelian::with('details.produk', 'pelanggan')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Pelanggan',
            'No HP Pelanggan',
            'Poin Pelanggan',
            'Produk',
            'Total Harga',
            'Total Bayar',
            'Total Diskon Poin',
            'Total Kembalian',
            'Tanggal Pembelian',
        ];
    }

    public function map($p): array
    {
        $produkList = $p->details->map(fn($d) => $d->produk->nama_produk . ' x' . $d->qty)->join(', ');
        $totalBayar = $p->total_harga - ($p->poin ?? 0) + ($p->kembalian ?? 0);

        $poinDiskon       = $p->poin ?? 0;
        $totalSetelahPoin = $p->total_harga - $poinDiskon;

        $totalBayar = ($p->total_bayar > 0) ? $p->total_bayar : $totalSetelahPoin;
        $kembalian  = ($p->total_bayar > 0) ? $p->kembalian   : 0;

        return [
            $p->nama_pelanggan ?? 'Bukan Member',
            $p->no_hp ?? '-',
            $p->pelanggan ? $p->pelanggan->poin : '-',
            $produkList,
            'Rp. ' . number_format($p->total_harga, 0, ',', '.'),
            'Rp. ' . number_format($totalBayar, 0, ',', '.'),
            'Rp. ' . number_format($poinDiskon, 0, ',', '.'),
            'Rp. ' . number_format($kembalian, 0, ',', '.'),
            \Carbon\Carbon::parse($p->tanggal_pembelian)->format('d-m-Y'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFD9EAD3'],
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 22,
            'B' => 18,
            'C' => 16,
            'D' => 30,
            'E' => 15,
            'F' => 15,
            'G' => 18,
            'H' => 18,
            'I' => 18,
        ];
    }
}
