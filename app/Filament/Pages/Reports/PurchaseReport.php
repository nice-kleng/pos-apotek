<?php

namespace App\Filament\Pages\Reports;

use App\Models\Purchase;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;

class PurchaseReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static string $view = 'filament.pages.reports.purchase-report';

    protected static ?string $navigationLabel = 'Laporan Pembelian';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Purchase::query()
                    ->when($this->tableFilters['date_from'] ?? null, function (Builder $query, $date) {
                        return $query->whereDate('purchase_date', '>=', $date);
                    })
                    ->when($this->tableFilters['date_until'] ?? null, function (Builder $query, $date) {
                        return $query->whereDate('purchase_date', '<=', $date);
                    })
                    ->when($this->tableFilters['supplier_id'] ?? null, function (Builder $query, $supplierId) {
                        return $query->where('supplier_id', $supplierId);
                    })
            )
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->label('Nomor Invoice'),
                Tables\Columns\TextColumn::make('purchase_date')
                    ->date()
                    ->sortable()
                    ->label('Tanggal'),
                Tables\Columns\TextColumn::make('supplier.name')
                    ->label('Supplier'),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User'),
            ])
            ->filters([
                Tables\Filters\Filter::make('date_from')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('date_from')
                            ->label('Dari Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['date_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('purchase_date', '>=', $date),
                        );
                    }),
                Tables\Filters\Filter::make('date_until')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('date_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['date_until'],
                            fn (Builder $query, $date): Builder => $query->whereDate('purchase_date', '<=', $date),
                        );
                    }),
                Tables\Filters\SelectFilter::make('supplier_id')
                    ->relationship('supplier', 'name')
                    ->label('Supplier'),
            ])
            ->defaultSort('purchase_date', 'desc')
            ->heading('Laporan Pembelian');
    }

}
