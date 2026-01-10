<?php

namespace App\Services;

use App\Models\Category;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductTemplateGenerator
{
    public static function generate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import Produk');

        // Headers
        $headers = [
            'A1' => ['value' => 'Nama Produk', 'width' => 30, 'required' => true],
            'B1' => ['value' => 'Kode Produk', 'width' => 15, 'required' => false],
            'C1' => ['value' => 'Barcode', 'width' => 18, 'required' => false],
            'D1' => ['value' => 'Kategori', 'width' => 20, 'required' => false],
            'E1' => ['value' => 'Harga Beli', 'width' => 15, 'required' => true],
            'F1' => ['value' => 'Harga Jual', 'width' => 15, 'required' => true],
            'G1' => ['value' => 'Stok', 'width' => 12, 'required' => true],
            'H1' => ['value' => 'Stok Minimum', 'width' => 15, 'required' => true],
            'I1' => ['value' => 'Tanggal Kadaluarsa', 'width' => 20, 'required' => false],
            'J1' => ['value' => 'Deskripsi', 'width' => 35, 'required' => false],
        ];

        // Set headers with styling
        foreach ($headers as $cell => $config) {
            $label = $config['value'] . ($config['required'] ? ' *' : '');
            $sheet->setCellValue($cell, $label);
            $sheet->getColumnDimension(substr($cell, 0, 1))->setWidth($config['width']);

            // Header styling
            $sheet->getStyle($cell)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $config['required'] ? 'FF6B6B' : '4ECDC4'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);
        }

        // Sample data rows
        $sampleData = [
            [
                'Paracetamol 500mg',
                'PRD001',
                '8991102123456',
                'Obat Bebas',
                '5000',
                '7000',
                '100',
                '10',
                '2025-12-31',
                'Obat pereda nyeri dan penurun panas',
            ],
        ];

        // Add sample data
        $row = 2;
        foreach ($sampleData as $data) {
            $col = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($col . $row, $value);
                $sheet->getStyle($col . $row)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CCCCCC'],
                        ],
                    ],
                ]);
                $col++;
            }
            $row++;
        }

        // Add instruction sheet
        $instructionSheet = $spreadsheet->createSheet();
        $instructionSheet->setTitle('Instruksi');

        $instructions = [
            ['INSTRUKSI IMPORT PRODUK', ''],
            ['', ''],
            ['1. Kolom dengan tanda (*) wajib diisi', ''],
            ['2. Format tanggal: YYYY-MM-DD (contoh: 2025-12-31)', ''],
            ['3. Harga dalam format angka tanpa titik atau koma (contoh: 5000)', ''],
            ['4. Kategori harus sudah ada di master data', ''],
            ['5. Kode produk dan barcode harus unik', ''],
            ['', ''],
            ['KATEGORI YANG TERSEDIA:', ''],
        ];

        // Add available categories
        $categories = Category::pluck('name')->toArray();
        foreach ($categories as $category) {
            $instructions[] = ['- ' . $category, ''];
        }

        $row = 1;
        foreach ($instructions as $instruction) {
            $instructionSheet->setCellValue('A' . $row, $instruction[0]);
            if ($row === 1) {
                $instructionSheet->getStyle('A' . $row)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                        'color' => ['rgb' => '2C3E50'],
                    ],
                ]);
            }
            $row++;
        }

        $instructionSheet->getColumnDimension('A')->setWidth(50);

        // Set active sheet back to template
        $spreadsheet->setActiveSheetIndex(0);

        // Generate file
        $writer = new Xlsx($spreadsheet);
        $filename = 'template_import_produk_' . now()->format('Y-m-d_His') . '.xlsx';
        $filepath = storage_path('app/public/' . $filename);

        $writer->save($filepath);

        return $filename;
    }
}
