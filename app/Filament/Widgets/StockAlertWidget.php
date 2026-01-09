<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class StockAlertWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()->whereColumn('stock', '<=', 'min_stock')->where('is_active', true)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Produk'),
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode'),
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->label('Stok')
                    ->color('danger'),
                Tables\Columns\TextColumn::make('min_stock')
                    ->numeric()
                    ->label('Stok Minimum'),
            ])
            ->heading('Produk dengan Stok Rendah')
            ->description('Produk yang stoknya sudah mencapai atau di bawah minimum');
    }
}
