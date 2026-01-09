<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Category;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Produk')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Produk'),
                        Forms\Components\TextInput::make('code')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->label('Kode Produk'),
                        Forms\Components\TextInput::make('barcode')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->label('Barcode'),
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Kategori'),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Harga & Stok')
                    ->schema([
                        Forms\Components\TextInput::make('purchase_price')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->default(0)
                            ->label('Harga Beli'),
                        Forms\Components\TextInput::make('selling_price')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->default(0)
                            ->label('Harga Jual'),
                        Forms\Components\TextInput::make('stock')
                            ->numeric()
                            ->required()
                            ->default(0)
                            ->label('Stok'),
                        Forms\Components\TextInput::make('min_stock')
                            ->numeric()
                            ->required()
                            ->default(0)
                            ->label('Stok Minimum'),
                        Forms\Components\DatePicker::make('expiry_date')
                            ->label('Tanggal Kadaluarsa'),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Lainnya')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Deskripsi'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama'),
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->label('Kode'),
                Tables\Columns\TextColumn::make('barcode')
                    ->searchable()
                    ->label('Barcode'),
                Tables\Columns\TextColumn::make('category.name')
                    ->searchable()
                    ->sortable()
                    ->label('Kategori'),
                Tables\Columns\TextColumn::make('selling_price')
                    ->money('IDR')
                    ->sortable()
                    ->label('Harga Jual'),
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->label('Stok')
                    ->color(fn ($record) => $record->isLowStock() ? 'danger' : null),
                Tables\Columns\TextColumn::make('expiry_date')
                    ->date()
                    ->sortable()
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
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Tidak Aktif'),
                Tables\Filters\Filter::make('low_stock')
                    ->label('Stok Rendah')
                    ->query(fn (Builder $query) => $query->whereColumn('stock', '<=', 'min_stock')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_any_product');
    }
}
