<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths
{
    public function collection()
    {
        return Product::with('category')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Produk',
            'Kode Produk',
            'Barcode',
            'Kategori',
            'Harga Beli',
            'Harga Jual',
            'Stok',
            'Stok Minimum',
            'Tanggal Kadaluarsa',
            'Deskripsi',
            'Status',
        ];
    }

    public function map($product): array
    {
        return [
            $product->name,
            $product->code,
            $product->barcode,
            $product->category?->name,
            $product->purchase_price,
            $product->selling_price,
            $product->stock,
            $product->min_stock,
            $product->expiry_date,
            $product->description,
            $product->is_active ? 'Aktif' : 'Tidak Aktif',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4ECDC4'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,  // Nama Produk
            'B' => 15,  // Kode
            'C' => 18,  // Barcode
            'D' => 20,  // Kategori
            'E' => 15,  // Harga Beli
            'F' => 15,  // Harga Jual
            'G' => 12,  // Stok
            'H' => 15,  // Stok Min
            'I' => 20,  // Expiry
            'J' => 35,  // Deskripsi
            'K' => 15,  // Status
        ];
    }
}
