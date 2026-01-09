<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Models\Sale;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Penjualan')
                    ->schema([
                        Forms\Components\TextInput::make('invoice_number')
                            ->disabled()
                            ->label('Nomor Invoice'),
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->disabled()
                            ->label('Kasir'),
                        Forms\Components\DatePicker::make('sale_date')
                            ->disabled()
                            ->label('Tanggal Penjualan'),
                    ])
                    ->columns(3),
                Forms\Components\Section::make('Detail Item')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                Forms\Components\TextInput::make('product.name')
                                    ->disabled()
                                    ->label('Produk'),
                                Forms\Components\TextInput::make('quantity')
                                    ->disabled()
                                    ->label('Jumlah'),
                                Forms\Components\TextInput::make('price')
                                    ->disabled()
                                    ->prefix('Rp')
                                    ->label('Harga'),
                                Forms\Components\TextInput::make('subtotal')
                                    ->disabled()
                                    ->prefix('Rp')
                                    ->label('Subtotal'),
                            ])
                            ->columns(4)
                            ->disabled()
                            ->label('Item'),
                    ]),
                Forms\Components\Section::make('Rincian Pembayaran')
                    ->schema([
                        Forms\Components\TextInput::make('subtotal')
                            ->disabled()
                            ->prefix('Rp')
                            ->label('Subtotal'),
                        Forms\Components\TextInput::make('discount')
                            ->disabled()
                            ->prefix('Rp')
                            ->label('Diskon'),
                        Forms\Components\TextInput::make('tax')
                            ->disabled()
                            ->prefix('Rp')
                            ->label('Pajak'),
                        Forms\Components\TextInput::make('total')
                            ->disabled()
                            ->prefix('Rp')
                            ->label('Total'),
                        Forms\Components\TextInput::make('paid')
                            ->disabled()
                            ->prefix('Rp')
                            ->label('Bayar'),
                        Forms\Components\TextInput::make('change')
                            ->disabled()
                            ->prefix('Rp')
                            ->label('Kembalian'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->label('Nomor Invoice'),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable()
                    ->label('Kasir'),
                Tables\Columns\TextColumn::make('sale_date')
                    ->date()
                    ->sortable()
                    ->label('Tanggal'),
                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Jumlah Item')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Kasir'),
                Tables\Filters\Filter::make('sale_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sale_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('sale_date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSales::route('/'),
            'view' => Pages\ViewSale::route('/{record}'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_any_sale');
    }
}
