<?php

namespace App\Filament\Resources\ProductResource\Importers;

use App\Models\Category;
use App\Models\Product;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class ProductImporter extends Importer
{
    protected static ?string $model = Product::class;

    public static function getCompletedNotificationBody(Import $import): string
    {
        $successfulRows = $import->successful_rows;
        $totalRows = $import->rows;

        return "Import produk selesai. Berhasil mengimpor {$successfulRows} dari {$totalRows} baris.";
    }

    public static function getOptionsFormComponents(): array
    {
        return [
            //
        ];
    }

    public function resolveRecord(): ?Product
    {
        return Product::firstOrNew([
            'code' => $this->data['code'],
        ]);
    }

    public static function getColumns(): array
    {
        return [
            \Filament\Actions\Imports\Importer\Column::make('name')
                ->label('Nama Produk')
                ->required(),
            \Filament\Actions\Imports\Importer\Column::make('code')
                ->label('Kode Produk'),
            \Filament\Actions\Imports\Importer\Column::make('barcode')
                ->label('Barcode'),
            \Filament\Actions\Imports\Importer\Column::make('category')
                ->label('Kategori')
                ->relationship('category', 'name', fn ($query) => $query->where('name', 'like', '%' . $this->data['category'] . '%')),
            \Filament\Actions\Imports\Importer\Column::make('purchase_price')
                ->label('Harga Beli')
                ->numeric()
                ->default(0),
            \Filament\Actions\Imports\Importer\Column::make('selling_price')
                ->label('Harga Jual')
                ->numeric()
                ->default(0),
            \Filament\Actions\Imports\Importer\Column::make('stock')
                ->label('Stok')
                ->numeric()
                ->default(0),
            \Filament\Actions\Imports\Importer\Column::make('min_stock')
                ->label('Stok Minimum')
                ->numeric()
                ->default(0),
            \Filament\Actions\Imports\Importer\Column::make('expiry_date')
                ->label('Tanggal Kadaluarsa')
                ->date(),
            \Filament\Actions\Imports\Importer\Column::make('description')
                ->label('Deskripsi'),
        ];
    }

    public function beforeSave(): void
    {
        $this->record->is_active = $this->record->is_active ?? true;
    }
}
