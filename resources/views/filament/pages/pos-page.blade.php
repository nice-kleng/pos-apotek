<div class="max-w-screen-2xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Left Column: Today's Sales History -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm h-[calc(100vh-120px)] flex flex-col">
                <div class="p-4 border-b dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        Riwayat Transaksi Hari Ini
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $this->todaySales->count() }} transaksi • Total: Rp {{ number_format($this->todaySales->sum('total'), 0, ',', '.') }}
                    </p>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-2">
                    @forelse($this->todaySales as $sale)
                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer transition"
                        wire:click="viewSaleDetail({{ $sale->id }})">
                        <div class="flex justify-between items-start mb-1">
                            <span class="font-medium text-sm text-gray-900 dark:text-gray-100">
                                {{ $sale->invoice_number }}
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $sale->created_at->format('H:i') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="text-xs text-gray-600 dark:text-gray-400">
                                <div>{{ $sale->user->name ?? 'Unknown' }}</div>
                                <div>{{ $sale->items->count() }} item(s)</div>
                            </div>
                            <span class="font-semibold text-orange-600">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Belum ada transaksi hari ini</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Middle Column: Product Search & Cart (Current Orders) -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Product Search -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4">
                <div class="relative">
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari produk (SKU, nama, atau barcode)..."
                        autofocus
                        class="w-full px-4 py-3 pr-10 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent dark:bg-gray-700 dark:text-gray-100" />
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if($this->products->isNotEmpty())
                <div class="mt-4 max-h-56 overflow-y-auto">
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-2 px-1">
                        {{ $this->products->count() }} produk ditemukan
                    </div>
                    <div class="space-y-1">
                        @foreach($this->products as $product)
                        <button
                            wire:click="addToCart({{ $product->id }})"
                            class="w-full p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-600 text-left transition flex justify-between items-center group">
                            <div class="flex-1">
                                <div class="font-medium text-gray-900 dark:text-gray-100">{{ $product->name }}</div>
                                <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <span class="px-2 py-0.5 bg-gray-200 dark:bg-gray-600 rounded">{{ $product->code ?? $product->barcode }}</span>
                                    <span>Stok: {{ $product->stock }}</span>
                                    @if($product->expiry_date)
                                    <span class="text-amber-600">Exp: {{ $product->expiry_date->format('m/Y') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-orange-600">
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Current Orders / Cart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                <div class="p-4 border-b dark:border-gray-700 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Keranjang Belanja</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ auth()->user()->name }} • {{ count($cart) }} item
                        </p>
                    </div>
                    @if(!empty($cart))
                    <button
                        wire:click="clearCart"
                        wire:confirm="Yakin ingin mengosongkan keranjang?"
                        class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Clear All
                    </button>
                    @endif
                </div>

                <div class="p-4 min-h-[300px] max-h-[400px] overflow-y-auto">
                    @if(empty($cart))
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">Keranjang kosong</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Scan barcode atau cari produk untuk memulai</p>
                    </div>
                    @else
                    <div class="space-y-3">
                        @foreach($cart as $index => $item)
                        <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg group">
                            <button
                                wire:click="removeFromCart({{ $index }})"
                                class="text-red-500 hover:text-red-700 opacity-0 group-hover:opacity-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-gray-900 dark:text-gray-100 truncate">{{ $item['name'] }}</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                    <span class="text-xs px-2 py-0.5 bg-gray-200 dark:bg-gray-600 rounded">{{ $item['code'] }}</span>
                                    <span>@ Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button
                                    wire:click="updateQuantity({{ $index }}, {{ $item['quantity'] - 1 }})"
                                    class="w-8 h-8 flex items-center justify-center bg-gray-200 dark:bg-gray-600 rounded hover:bg-orange-500 hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </button>

                                <input
                                    type="number"
                                    value="{{ $item['quantity'] }}"
                                    wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                    class="w-16 text-center border dark:border-gray-600 rounded py-1 font-semibold dark:bg-gray-600 dark:text-gray-100 focus:ring-2 focus:ring-orange-500"
                                    min="1" />

                                <button
                                    wire:click="updateQuantity({{ $index }}, {{ $item['quantity'] + 1 }})"
                                    class="w-8 h-8 flex items-center justify-center bg-gray-200 dark:bg-gray-600 rounded hover:bg-orange-500 hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>

                            <div class="text-right min-w-[120px]">
                                <div class="font-bold text-orange-600">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Summary -->
                <div class="p-4 border-t dark:border-gray-700 space-y-3 bg-gray-50 dark:bg-gray-900">
                    <div class="flex justify-between text-gray-600 dark:text-gray-400">
                        <span>Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center text-gray-600 dark:text-gray-400">
                        <span>Diskon</span>
                        <input
                            type="number"
                            wire:model.live="discount"
                            class="w-32 px-3 py-1 text-right border dark:border-gray-600 rounded dark:bg-gray-700 dark:text-gray-100 text-sm"
                            placeholder="0"
                            min="0" />
                    </div>

                    <div class="flex justify-between items-center text-gray-600 dark:text-gray-400">
                        <span>Pajak</span>
                        <input
                            type="number"
                            wire:model.live="tax"
                            class="w-32 px-3 py-1 text-right border dark:border-gray-600 rounded dark:bg-gray-700 dark:text-gray-100 text-sm"
                            placeholder="0"
                            min="0" />
                    </div>

                    <div class="flex justify-between text-xl font-bold text-gray-900 dark:text-gray-100 pt-3 border-t dark:border-gray-700">
                        <span>Total</span>
                        <span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button
                        wire:click="openPaymentModal"
                        @disabled(empty($cart))
                        class="w-full py-4 bg-orange-500 hover:bg-orange-600 disabled:bg-gray-300 dark:disabled:bg-gray-600 text-white text-lg font-bold rounded-lg transition disabled:cursor-not-allowed shadow-lg hover:shadow-xl">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Proses Pembayaran
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    @if($showPaymentModal)
    <div class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" aria-hidden="true"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0" wire:click.self="closePaymentModal">
                <div class="relative transform overflow-hidden rounded-xl bg-white dark:bg-gray-800 text-left shadow-2xl transition-all sm:my-8 w-full max-w-md" wire:click.stop>
                    <div class="p-6">
                        <!-- Header -->
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Pembayaran</h3>
                            <button wire:click="closePaymentModal" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <button class="px-6 py-2 bg-orange-500 text-white rounded-lg font-medium shadow-md">
                                <span class="flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Tunai / Cash
                                </span>
                            </button>
                        </div>

                        <!-- Summary -->
                        <div class="space-y-2 mb-6 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Subtotal</span>
                                <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>

                            @if($discount > 0)
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Diskon</span>
                                <span class="text-green-600">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                            @endif

                            @if($tax > 0)
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Pajak</span>
                                <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            @endif

                            <div class="flex justify-between text-lg font-bold border-t pt-2 dark:border-gray-600">
                                <span>Total</span>
                                <span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Payment Input Display -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jumlah Bayar
                            </label>
                            <div class="relative">
                                <div class="w-full px-4 py-4 border-2 dark:border-gray-600 rounded-lg text-right text-2xl font-bold dark:bg-gray-700 dark:text-gray-100 {{ $paid >= $total ? 'border-green-500 bg-green-50 dark:bg-green-900' : 'border-orange-500 bg-orange-50 dark:bg-orange-900' }}">
                                    Rp {{ number_format($paid, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="text-right mt-2">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Kembalian: </span>
                                <span class="text-lg font-bold {{ $change > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                    Rp {{ number_format($change, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div class="grid grid-cols-4 gap-2 mb-4">
                            <button wire:click="numpadPress('exact')" class="py-2 bg-blue-100 dark:bg-blue-900 hover:bg-blue-200 dark:hover:bg-blue-800 text-blue-700 dark:text-blue-300 rounded text-sm font-medium">Pas</button>
                            <button wire:click="numpadPress('{{ $total + 5000 }}')" class="py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded text-sm font-medium">+5k</button>
                            <button wire:click="numpadPress('{{ $total + 10000 }}')" class="py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded text-sm font-medium">+10k</button>
                            <button wire:click="numpadPress('{{ $total + 50000 }}')" class="py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded text-sm font-medium">+50k</button>
                        </div>

                        <!-- Numpad -->
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <button wire:click="numpadPress('7')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">7</button>
                            <button wire:click="numpadPress('8')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">8</button>
                            <button wire:click="numpadPress('9')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">9</button>

                            <button wire:click="numpadPress('4')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">4</button>
                            <button wire:click="numpadPress('5')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">5</button>
                            <button wire:click="numpadPress('6')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">6</button>

                            <button wire:click="numpadPress('1')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">1</button>
                            <button wire:click="numpadPress('2')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">2</button>
                            <button wire:click="numpadPress('3')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">3</button>

                            <button wire:click="numpadPress('0')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">0</button>
                            <button wire:click="numpadPress('000')" class="py-4 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg font-semibold text-lg">000</button>
                            <button wire:click="numpadPress('backspace')" class="py-4 bg-red-100 dark:bg-red-900 hover:bg-red-200 dark:hover:bg-red-800 rounded-lg font-semibold text-red-600 dark:text-red-300">
                                <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414 6.414a2 2 0 001.414.586H19a2 2 0 002-2V7a2 2 0 00-2-2h-8.172a2 2 0 00-1.414.586L3 12z" />
                                </svg>
                            </button>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-3">
                            <button
                                wire:click="processSale"
                                @if($paid < $total) disabled @endif
                                class="py-4 bg-orange-500 hover:bg-orange-600 disabled:bg-gray-300 dark:disabled:bg-gray-600 text-white font-bold rounded-lg disabled:cursor-not-allowed shadow-lg hover:shadow-xl transition text-lg">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Bayar
                                </span>
                            </button>
                            <button
                                wire:click="closePaymentModal"
                                class="py-4 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-lg transition">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @script
    <script>
        // Handle sale completed
        $wire.on('sale-completed', (event) => {
            if (confirm('Transaksi berhasil!\n\nInvoice: ' + event[0].saleId + '\n\nCetak struk?')) {
                window.open('/admin/sales/' + event[0].saleId + '/print', '_blank');
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // F2 - Focus search
            if (e.key === 'F2') {
                e.preventDefault();
                document.querySelector('input[wire\\:model\\.live\\.debounce\\.300ms="search"]')?.focus();
            }

            // F9 - Open payment
            if (e.key === 'F9') {
                e.preventDefault();
                @this.openPaymentModal();
            }

            // Esc - Close modal
            if (e.key === 'Escape' && @this.showPaymentModal) {
                @this.closePaymentModal();
            }
        });
    </script>
    @endscript
</div>
