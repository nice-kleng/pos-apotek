<?php

namespace App\Filament\Pages\Reports;

use App\Models\Sale;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;

class SalesReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.reports.sales-report';

    protected static ?string $navigationLabel = 'Laporan Penjualan';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Sale::query()
                    ->when($this->tableFilters['date_from'] ?? null, function (Builder $query, $date) {
                        return $query->whereDate('sale_date', '>=', $date);
                    })
                    ->when($this->tableFilters['date_until'] ?? null, function (Builder $query, $date) {
                        return $query->whereDate('sale_date', '<=', $date);
                    })
            )
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->label('Nomor Invoice'),
                Tables\Columns\TextColumn::make('sale_date')
                    ->date()
                    ->sortable()
                    ->label('Tanggal'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Kasir'),
                Tables\Columns\TextColumn::make('subtotal')
                    ->money('IDR')
                    ->label('Subtotal'),
                Tables\Columns\TextColumn::make('discount')
                    ->money('IDR')
                    ->label('Diskon'),
                Tables\Columns\TextColumn::make('tax')
                    ->money('IDR')
                    ->label('Pajak'),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total'),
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
                            fn (Builder $query, $date): Builder => $query->whereDate('sale_date', '>=', $date),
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
                            fn (Builder $query, $date): Builder => $query->whereDate('sale_date', '<=', $date),
                        );
                    }),
            ])
            ->defaultSort('sale_date', 'desc')
            ->heading('Laporan Penjualan');
    }

}
