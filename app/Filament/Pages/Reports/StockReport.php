<?php

namespace App\Filament\Pages\Reports;

use App\Models\Product;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;

class StockReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static string $view = 'filament.pages.reports.stock-report';

    protected static ?string $navigationLabel = 'Laporan Stok';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->when($this->tableFilters['category_id'] ?? null, function (Builder $query, $categoryId) {
                        return $query->where('category_id', $categoryId);
                    })
                    ->when($this->tableFilters['low_stock'] ?? null, function (Builder $query) {
                        return $query->whereColumn('stock', '<=', 'min_stock');
                    })
                    ->when($this->tableFilters['expired'] ?? null, function (Builder $query) {
                        return $query->where('expiry_date', '<=', now());
                    })
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Nama Produk'),
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->label('Kode'),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori'),
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->label('Stok')
                    ->color(fn ($record) => $record->isLowStock() ? 'danger' : null),
                Tables\Columns\TextColumn::make('min_stock')
                    ->numeric()
                    ->label('Stok Minimum'),
                Tables\Columns\TextColumn::make('expiry_date')
                    ->date()
                    ->label('Kadaluarsa')
                    ->color(fn ($record) => $record->isExpired() ? 'danger' : null),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Kategori'),
                Tables\Filters\Filter::make('low_stock')
                    ->label('Stok Rendah')
                    ->query(fn (Builder $query) => $query->whereColumn('stock', '<=', 'min_stock')),
                Tables\Filters\Filter::make('expired')
                    ->label('Kadaluarsa')
                    ->query(fn (Builder $query) => $query->where('expiry_date', '<=', now())),
            ])
            ->defaultSort('name')
            ->heading('Laporan Stok');
    }

}
