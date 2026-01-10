<?php

namespace App\Filament\Pages;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Filament\Pages\Page;
use Illuminate\Support\Str;
use Livewire\Attributes\On;

class PosPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string $view = 'filament.pages.pos-page';

    protected static ?string $navigationLabel = 'POS / Kasir';

    protected static ?int $navigationSort = 10;

    // Override layout untuk full-screen
    protected static string $layout = 'layouts.pos-layout';

    public $search = '';
    public $cart = [];
    public $discount = 0;
    public $tax = 0;
    public $paid = 0;
    public $subtotal = 0;
    public $total = 0;
    public $change = 0;
    public $showPaymentModal = false;

    public function mount(): void
    {
        $this->cart = [];
    }

    public function updatedSearch(): void
    {
        // Auto add removed as per request
    }

    public function addToCart($productId): void
    {
        $product = Product::find($productId);

        if (!$product || !$product->is_active) {
            $this->dispatch('notify', type: 'error', message: 'Produk tidak ditemukan atau tidak aktif');
            return;
        }

        // Check expiry date
        if ($product->isExpired()) {
            $this->dispatch('notify', type: 'error', message: 'Produk sudah kadaluarsa');
            return;
        }

        if ($product->stock <= 0) {
            $this->dispatch('notify', type: 'error', message: 'Stok produk habis');
            return;
        }

        $existingIndex = collect($this->cart)->search(function ($item) use ($productId) {
            return $item['product_id'] == $productId;
        });

        if ($existingIndex !== false) {
            $currentQty = $this->cart[$existingIndex]['quantity'];
            if ($currentQty >= $product->stock) {
                $this->dispatch('notify', type: 'error', message: 'Stok tidak mencukupi');
                return;
            }
            $this->cart[$existingIndex]['quantity']++;
        } else {
            $this->cart[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'price' => $product->selling_price,
                'quantity' => 1,
                'subtotal' => $product->selling_price,
            ];
        }

        $this->updateCart();
        $this->search = '';
        $this->dispatch('notify', type: 'success', message: "{$product->name} ditambahkan");
    }

    public function removeFromCart($index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
        $this->updateCart();
    }

    public function updateQuantity($index, $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeFromCart($index);
            return;
        }

        $product = Product::find($this->cart[$index]['product_id']);
        if ($quantity > $product->stock) {
            $this->dispatch('notify', type: 'error', message: 'Stok tidak mencukupi');
            return;
        }

        $this->cart[$index]['quantity'] = (int)$quantity;
        $this->cart[$index]['subtotal'] = $this->cart[$index]['price'] * $quantity;
        $this->updateCart();
    }

    public function updateCart(): void
    {
        $this->subtotal = collect($this->cart)->sum('subtotal');
        $this->total = $this->subtotal - $this->discount + $this->tax;
        $this->calculateChange();
    }

    public function updatedDiscount(): void
    {
        $this->discount = max(0, $this->discount);
        $this->updateCart();
    }

    public function updatedTax(): void
    {
        $this->tax = max(0, $this->tax);
        $this->updateCart();
    }

    public function updatedPaid(): void
    {
        $this->paid = max(0, $this->paid);
        $this->calculateChange();
    }

    public function calculateChange(): void
    {
        $this->change = max(0, $this->paid - $this->total);
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->discount = 0;
        $this->tax = 0;
        $this->paid = 0;
        $this->updateCart();
    }

    public function openPaymentModal(): void
    {
        if (empty($this->cart)) {
            $this->dispatch('notify', type: 'error', message: 'Keranjang kosong');
            return;
        }

        $this->showPaymentModal = true;
        $this->paid = 0;
    }

    public function closePaymentModal(): void
    {
        $this->showPaymentModal = false;
        $this->paid = 0;
        $this->change = 0;
    }

    // public function processSale(): void
    // {
    //     if (empty($this->cart)) {
    //         $this->dispatch('notify', type: 'error', message: 'Keranjang kosong');
    //         return;
    //     }

    //     if ($this->paid < $this->total) {
    //         $this->dispatch('notify', type: 'error', message: 'Pembayaran tidak mencukupi');
    //         return;
    //     }

    //     // Validate stock and expiry
    //     foreach ($this->cart as $item) {
    //         $product = Product::find($item['product_id']);

    //         if ($product->stock < $item['quantity']) {
    //             $this->dispatch('notify', type: 'error', message: "Stok {$product->name} tidak mencukupi");
    //             return;
    //         }

    //         if ($product->isExpired()) {
    //             $this->dispatch('notify', type: 'error', message: "{$product->name} sudah kadaluarsa");
    //             return;
    //         }
    //     }

    //     // Create sale
    //     $sale = Sale::create([
    //         'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
    //         'user_id' => auth()->id(),
    //         'sale_date' => now(),
    //         'subtotal' => $this->subtotal,
    //         'discount' => $this->discount,
    //         'tax' => $this->tax,
    //         'total' => $this->total,
    //         'paid' => $this->paid,
    //         'change' => $this->change,
    //     ]);

    //     // Create sale items and update stock
    //     foreach ($this->cart as $item) {
    //         SaleItem::create([
    //             'sale_id' => $sale->id,
    //             'product_id' => $item['product_id'],
    //             'quantity' => $item['quantity'],
    //             'price' => $item['price'],
    //             'subtotal' => $item['subtotal'],
    //         ]);

    //         // Decrease stock
    //         $product = Product::find($item['product_id']);
    //         $product->decrement('stock', $item['quantity']);
    //     }

    //     $this->dispatch('notify', type: 'success', message: 'Transaksi berhasil!');
    //     $this->dispatch('sale-completed', saleId: $sale->id);

    //     // Auto print receipt
    //     $this->dispatch('print-receipt', saleId: $sale->id);

    //     $this->closePaymentModal();
    //     $this->clearCart();
    // }

    public function processSale(): void
    {
        if (empty($this->cart)) {
            $this->dispatch('notify', type: 'error', message: 'Keranjang kosong');
            return;
        }

        if ($this->paid < $this->total) {
            $this->dispatch('notify', type: 'error', message: 'Pembayaran tidak mencukupi');
            return;
        }

        // Validate stock and expiry
        foreach ($this->cart as $item) {
            $product = Product::find($item['product_id']);

            if ($product->stock < $item['quantity']) {
                $this->dispatch('notify', type: 'error', message: "Stok {$product->name} tidak mencukupi");
                return;
            }

            if ($product->isExpired()) {
                $this->dispatch('notify', type: 'error', message: "{$product->name} sudah kadaluarsa");
                return;
            }
        }

        // Create sale
        $sale = Sale::create([
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'sale_date' => now(),
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'total' => $this->total,
            'paid' => $this->paid,
            'change' => $this->change,
        ]);

        // Create sale items and update stock
        foreach ($this->cart as $item) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
            ]);

            // Decrease stock
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['quantity']);
        }

        $this->dispatch('notify', type: 'success', message: 'Transaksi berhasil!');

        // Dispatch events dengan format yang benar
        $this->dispatch('sale-completed', saleId: $sale->id);
        $this->dispatch('print-receipt', saleId: $sale->id);

        $this->closePaymentModal();
        $this->clearCart();
    }

    public function getProductsProperty()
    {
        if (empty($this->search)) {
            return collect();
        }

        return Product::where('is_active', true)
            ->where(function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhere('code', 'like', "%{$this->search}%")
                    ->orWhere('barcode', 'like', "%{$this->search}%");
            })
            ->where('stock', '>', 0)
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>', now());
            })
            ->limit(10)
            ->get();
    }

    public function getTodaySalesProperty()
    {
        return Sale::whereDate('sale_date', today())
            ->with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
    }

    public function viewSaleDetail($saleId): void
    {
        // Redirect to sale detail or open modal
        $this->redirect(route('filament.admin.resources.sales.view', $saleId));
    }
}
