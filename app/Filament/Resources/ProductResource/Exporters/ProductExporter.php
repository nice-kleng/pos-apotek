<?php

namespace App\Filament\Resources\ProductResource\Exporters;

use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ProductExporter extends Exporter
{
    protected static ?string $model = \App\Models\Product::class;

    public static function getCompletedNotificationBody(Export $export): string
    {
        $successfulRows = $export->successful_rows;
        $totalRows = $export->rows;

        return "Export produk selesai. Berhasil mengekspor {$successfulRows} dari {$totalRows} baris.";
    }

    public static function getColumns(): array
    {
        return [
            \Filament\Actions\Exports\Exporter\Column::make('name')
                ->label('Nama Produk'),
            \Filament\Actions\Exports\Exporter\Column::make('code')
                ->label('Kode Produk'),
            \Filament\Actions\Exports\Exporter\Column::make('barcode')
                ->label('Barcode'),
            \Filament\Actions\Exports\Exporter\Column::make('category.name')
                ->label('Kategori'),
            \Filament\Actions\Exports\Exporter\Column::make('purchase_price')
                ->label('Harga Beli'),
            \Filament\Actions\Exports\Exporter\Column::make('selling_price')
                ->label('Harga Jual'),
            \Filament\Actions\Exports\Exporter\Column::make('stock')
                ->label('Stok'),
            \Filament\Actions\Exports\Exporter\Column::make('min_stock')
                ->label('Stok Minimum'),
            \Filament\Actions\Exports\Exporter\Column::make('expiry_date')
                ->label('Tanggal Kadaluarsa'),
            \Filament\Actions\Exports\Exporter\Column::make('description')
                ->label('Deskripsi'),
            \Filament\Actions\Exports\Exporter\Column::make('is_active')
                ->label('Aktif'),
        ];
    }
}
