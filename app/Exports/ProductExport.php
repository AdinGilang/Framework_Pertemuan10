<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class ProductExport implements FromCollection, WithHeadings, WithStyles, WithEvents
{
    /**
     * Ambil data produk dari database
     */
    public function collection()
    {
        return Product::select('id', 'product_name', 'unit', 'type', 'information', 'qty', 'producer')->get();
    }

    /**
     * Tambahkan heading (judul laporan + tabel)
     */
    public function headings(): array
    {
        $periode = Carbon::now()->translatedFormat('F Y'); // otomatis: "Oktober 2025", dst

        return [
            ['PT. AG Corporation'],
            ['Laporan Data Produk'],
            ["Periode {$periode}"],
            [],
            ['ID', 'Nama Produk', 'Unit', 'Type', 'Information', 'Qty', 'Producer']
        ];
    }

    /**
     * Styling dasar untuk teks & alignment
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            2 => ['font' => ['bold' => true, 'size' => 12], 'alignment' => ['horizontal' => 'center']],
            3 => ['alignment' => ['horizontal' => 'center']],
            5 => ['font' => ['bold' => true], 'alignment' => ['horizontal' => 'center']],
        ];
    }

    /**
     * Event setelah sheet dibuat → merge, border, autosize
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Merge untuk judul & subjudul
                $event->sheet->mergeCells('A1:G1');
                $event->sheet->mergeCells('A2:G2');
                $event->sheet->mergeCells('A3:G3');

                // Lebar kolom otomatis
                foreach (range('A', 'G') as $col) {
                    $event->sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Tambahkan border untuk tabel data
                $lastRow = $event->sheet->getHighestRow();
                $event->sheet->getStyle("A5:G{$lastRow}")
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['argb' => '000000'],
                            ],
                        ],
                    ]);
            },
        ];
    }
}
