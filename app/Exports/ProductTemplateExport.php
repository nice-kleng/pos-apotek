<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProductTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, ShouldAutoSize
{
    public function array(): array
    {
        // ✅ Return KOSONG untuk template (user akan isi sendiri)
        // Atau bisa return 1 contoh saja
        return [
            // Contoh data (opsional - bisa dihapus jika mau template kosong)
            [
                'Paracetamol 500mg',        // nama_produk
                'PRD001',                    // kode_produk
                '8991102123456',            // barcode
                'Obat Bebas',               // kategori
                5000,                        // harga_beli
                7000,                        // harga_jual
                100,                         // stok
                10,                          // stok_minimum
                '2025-12-31',               // tanggal_kadaluarsa
                'Obat pereda nyeri dan penurun panas', // deskripsi
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'nama_produk',
            'kode_produk',
            'barcode',
            'kategori',
            'harga_beli',
            'harga_jual',
            'stok',
            'stok_minimum',
            'tanggal_kadaluarsa',
            'deskripsi',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style untuk header row (baris 1)
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'], // Biru profesional
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Set row height untuk header
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Add borders ke semua cells yang ada data
        $highestRow = $sheet->getHighestRow();
        if ($highestRow > 1) {
            $sheet->getStyle('A1:J' . $highestRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'D0D0D0'],
                    ],
                ],
            ]);
        } else {
            // Kalau cuma header, border header aja
            $sheet->getStyle('A1:J1')->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                ],
            ]);
        }

        // ✅ PENTING: Freeze header row agar tidak ikut scroll
        $sheet->freezePane('A2');

        // ✅ Add comment/note di header untuk panduan user
        $sheet->getComment('A1')->getText()->createTextRun(
            "WAJIB DIISI\nNama produk tidak boleh kosong"
        );

        $sheet->getComment('E1')->getText()->createTextRun(
            "WAJIB DIISI\nFormat: angka saja (contoh: 5000)\nTanpa Rp, titik, atau koma"
        );

        $sheet->getComment('F1')->getText()->createTextRun(
            "WAJIB DIISI\nFormat: angka saja (contoh: 7000)\nTanpa Rp, titik, atau koma"
        );

        $sheet->getComment('G1')->getText()->createTextRun(
            "WAJIB DIISI\nFormat: angka bulat (contoh: 100)\nTanpa satuan"
        );

        $sheet->getComment('H1')->getText()->createTextRun(
            "WAJIB DIISI\nFormat: angka bulat (contoh: 10)"
        );

        $sheet->getComment('I1')->getText()->createTextRun(
            "OPSIONAL\nFormat: YYYY-MM-DD\nContoh: 2025-12-31"
        );

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,  // nama_produk
            'B' => 15,  // kode_produk
            'C' => 18,  // barcode
            'D' => 20,  // kategori
            'E' => 15,  // harga_beli
            'F' => 15,  // harga_jual
            'G' => 12,  // stok
            'H' => 15,  // stok_minimum
            'I' => 20,  // tanggal_kadaluarsa
            'J' => 35,  // deskripsi
        ];
    }
}
