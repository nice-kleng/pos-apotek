<?php

namespace App\Filament\Resources\PurchaseResource\Pages;

use App\Filament\Resources\PurchaseResource;
use App\Models\Product;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['total'] = 0;

        return $data;
    }

    protected function afterCreate(): void
    {
        $purchase = $this->record;
        $total = 0;

        foreach ($purchase->items as $item) {
            $total += $item->subtotal;
            
            // Update stock
            $product = Product::find($item->product_id);
            if ($product) {
                $product->increment('stock', $item->quantity);
            }
        }

        $purchase->update(['total' => $total]);
    }
}
