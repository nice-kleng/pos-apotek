<?php

namespace App\Filament\Resources\PurchaseResource\Pages;

use App\Filament\Resources\PurchaseResource;
use App\Models\Product;
use Filament\Resources\Pages\CreateRecord;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['total'] = 0;

        // Hitung subtotal untuk setiap item jika belum ada
        if (isset($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as &$item) {
                // Jika subtotal kosong atau 0, hitung ulang
                if (empty($item['subtotal']) || $item['subtotal'] == 0 || empty($item['quantity']) || $item['quantity'] == 0) {
                    $item['subtotal'] = ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
                }
            }
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $purchase = $this->record;
        $total = 0;

        foreach ($purchase->items as $item) {
            // Pastikan subtotal benar
            if ($item->subtotal == 0 || is_null($item->subtotal)) {
                $item->subtotal = $item->price * $item->quantity;
                $item->save();
            }

            $total += $item->subtotal;

            // Update stock
            $product = Product::find($item->product_id);
            if ($product) {
                $product->increment('stock', $item->quantity);
            }
        }

        // Update total purchase
        $purchase->update(['total' => $total]);
    }
}
