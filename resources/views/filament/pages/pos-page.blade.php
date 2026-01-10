<div class="max-w-screen-2xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Left Column: Today's Sales History -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm h-[calc(100vh-120px)] flex flex-col">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Riwayat Transaksi Hari Ini
                    </h3>
                    <p class="text-sm text-gray-500">
                        {{ $this->todaySales->count() }} transaksi • Total: Rp
                        {{ number_format($this->todaySales->sum('total'), 0, ',', '.') }}
                    </p>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-2">
                    @forelse($this->todaySales as $sale)
                        <div class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100 cursor-pointer transition"
                            wire:click="viewSaleDetail({{ $sale->id }})">
                            <div class="flex justify-between items-start mb-1">
                                <span class="font-medium text-sm text-gray-900">
                                    {{ $sale->invoice_number }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ $sale->created_at->format('H:i') }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="text-xs text-gray-600">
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
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-gray-500 text-sm">Belum ada transaksi hari ini</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Middle Column: Product Search & Cart -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Product Search -->
            <div class="bg-white rounded-lg shadow-sm p-4">
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Cari produk (SKU, nama, atau barcode)..."
                        class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-white text-gray-900" />
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                @if ($this->products->isNotEmpty())
                    <div class="mt-4 max-h-56 overflow-y-auto">
                        <div class="text-xs text-gray-500 mb-2 px-1">
                            {{ $this->products->count() }} produk ditemukan
                        </div>
                        <div class="space-y-1">
                            @foreach ($this->products as $product)
                                <button wire:click="addToCart({{ $product->id }})"
                                    class="w-full p-3 bg-gray-50 rounded-lg hover:bg-orange-50 text-left transition flex justify-between items-center group">
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                        <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                            <span
                                                class="px-2 py-0.5 bg-gray-200 rounded">{{ $product->code ?? $product->barcode }}</span>
                                            <span>Stok: {{ $product->stock }}</span>
                                            @if ($product->expiry_date)
                                                <span class="text-amber-600">Exp:
                                                    {{ $product->expiry_date->format('m/Y') }}</span>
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
            <div class="bg-white rounded-lg shadow-sm">
                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Keranjang Belanja</h3>
                        <p class="text-sm text-gray-500">
                            {{ auth()->user()->name }} • {{ count($cart) }} item
                        </p>
                    </div>
                    @if (!empty($cart))
                        <button wire:click="clearCart" wire:confirm="Yakin ingin mengosongkan keranjang?"
                            class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Clear All
                        </button>
                    @endif
                </div>

                <div class="p-4 min-h-[300px] max-h-[400px] overflow-y-auto">
                    @if (empty($cart))
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <p class="text-gray-500 font-medium">Keranjang kosong</p>
                            <p class="text-sm text-gray-400 mt-1">Scan barcode atau cari produk untuk memulai</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($cart as $index => $item)
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg group">
                                    <button wire:click="removeFromCart({{ $index }})"
                                        class="text-red-500 hover:text-red-700 opacity-0 group-hover:opacity-100 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>

                                    <div class="flex-1 min-w-0">
                                        <div class="font-medium text-gray-900 truncate">{{ $item['name'] }}</div>
                                        <div class="text-sm text-gray-600 flex items-center gap-2">
                                            <span
                                                class="text-xs px-2 py-0.5 bg-gray-200 rounded">{{ $item['code'] }}</span>
                                            <span>@ Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button
                                            wire:click="updateQuantity({{ $index }}, {{ $item['quantity'] - 1 }})"
                                            class="w-8 h-8 flex items-center justify-center bg-gray-200 rounded hover:bg-orange-500 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 12H4" />
                                            </svg>
                                        </button>

                                        <input type="number" value="{{ $item['quantity'] }}"
                                            wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                            class="w-16 text-center border border-gray-300 rounded py-1 font-semibold bg-white text-gray-900 focus:ring-2 focus:ring-orange-500"
                                            min="1" />

                                        <button
                                            wire:click="updateQuantity({{ $index }}, {{ $item['quantity'] + 1 }})"
                                            class="w-8 h-8 flex items-center justify-center bg-gray-200 rounded hover:bg-orange-500 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4" />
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
                <div class="p-4 border-t border-gray-200 space-y-3 bg-gray-50">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center text-gray-600">
                        <span>Diskon</span>
                        <input type="number" wire:model.live="discount"
                            class="w-32 px-3 py-1 text-right border border-gray-300 rounded bg-white text-gray-900 text-sm focus:ring-2 focus:ring-orange-500"
                            placeholder="0" min="0" />
                    </div>

                    <div class="flex justify-between items-center text-gray-600">
                        <span>Pajak</span>
                        <input type="number" wire:model.live="tax"
                            class="w-32 px-3 py-1 text-right border border-gray-300 rounded bg-white text-gray-900 text-sm focus:ring-2 focus:ring-orange-500"
                            placeholder="0" min="0" />
                    </div>

                    <div class="flex justify-between text-xl font-bold text-gray-900 pt-3 border-t border-gray-200">
                        <span>Total</span>
                        <span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button wire:click="openPaymentModal" @disabled(empty($cart))
                        class="w-full py-4 bg-orange-500 hover:bg-orange-600 disabled:bg-gray-300 text-white text-lg font-bold rounded-lg transition disabled:cursor-not-allowed shadow-lg hover:shadow-xl">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Proses Pembayaran
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    @if ($showPaymentModal)
        <div class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true"
            x-data="{ mounted: false }" x-init="mounted = true;
            $nextTick(() => {
                const input = $el.querySelector('input[type=number]');
                if (input) {
                    setTimeout(() => input.focus(), 100);
                }
            });">
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" aria-hidden="true"></div>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0"
                    wire:click.self="closePaymentModal">
                    <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-md"
                        wire:click.stop>
                        <div class="p-6">
                            <!-- Header -->
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Pembayaran</h3>
                                <button wire:click="closePaymentModal" type="button"
                                    class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Payment Method -->
                            <div class="mb-6">
                                <button type="button"
                                    class="px-6 py-2 bg-orange-500 text-white rounded-lg font-medium shadow-md">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Tunai / Cash
                                    </span>
                                </button>
                            </div>

                            <!-- Summary -->
                            <div class="space-y-2 mb-6 bg-gray-50 p-4 rounded-lg">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>

                                @if ($discount > 0)
                                    <div class="flex justify-between text-gray-600">
                                        <span>Diskon</span>
                                        <span class="text-green-600">- Rp
                                            {{ number_format($discount, 0, ',', '.') }}</span>
                                    </div>
                                @endif

                                @if ($tax > 0)
                                    <div class="flex justify-between text-gray-600">
                                        <span>Pajak</span>
                                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                                    </div>
                                @endif

                                <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-2">
                                    <span>Total</span>
                                    <span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Payment Input -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jumlah Bayar
                                </label>
                                <input type="number" wire:model.live="paid" placeholder="Masukkan jumlah bayar"
                                    class="w-full px-4 py-4 border-2 {{ $paid >= $total ? 'border-green-500 bg-green-50' : 'border-orange-500 bg-orange-50' }} rounded-lg text-right text-2xl font-bold text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                    min="0" inputmode="numeric" />
                                <div class="text-right mt-2">
                                    <span class="text-sm text-gray-600">Kembalian: </span>
                                    <span
                                        class="text-lg font-bold {{ $change > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                        Rp {{ number_format($change, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Quick Amount Buttons -->
                            <div class="grid grid-cols-4 gap-2 mb-6">
                                <button type="button" wire:click="$set('paid', {{ $total }})"
                                    class="py-3 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg text-sm font-semibold transition">
                                    Pas
                                </button>
                                <button type="button" wire:click="$set('paid', {{ $total + 5000 }})"
                                    class="py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition">
                                    +5k
                                </button>
                                <button type="button" wire:click="$set('paid', {{ $total + 10000 }})"
                                    class="py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition">
                                    +10k
                                </button>
                                <button type="button" wire:click="$set('paid', {{ $total + 50000 }})"
                                    class="py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition">
                                    +50k
                                </button>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" wire:click="processSale"
                                    @if ($paid < $total) disabled @endif
                                    class="py-4 bg-orange-500 hover:bg-orange-600 disabled:bg-gray-300 text-white font-bold rounded-lg disabled:cursor-not-allowed shadow-lg hover:shadow-xl transition text-lg">
                                    <span class="flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        Bayar
                                    </span>
                                </button>
                                <button type="button" wire:click="closePaymentModal"
                                    class="py-4 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition">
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
            // Handle print receipt
            $wire.on('print-receipt', (event) => {
                console.log('Print receipt event:', event);

                // Ambil saleId dari event
                let saleId = null;

                if (Array.isArray(event) && event.length > 0) {
                    saleId = event[0].saleId || event[0];
                } else if (typeof event === 'object') {
                    saleId = event.saleId;
                } else {
                    saleId = event;
                }

                if (!saleId) {
                    console.error('Sale ID not found in event:', event);
                    return;
                }

                console.log('Opening receipt for sale ID:', saleId);

                // Open print window
                const printUrl = '/admin/sales/' + saleId + '/print';
                const printWindow = window.open(printUrl, '_blank');

                if (!printWindow) {
                    alert('Popup blocked! Please allow popups for this site.');
                    return;
                }

                // Focus window after delay
                setTimeout(() => {
                    if (printWindow && !printWindow.closed) {
                        printWindow.focus();
                    }
                }, 500);
            });

            // Handle sale completed
            $wire.on('sale-completed', (event) => {
                console.log('Sale completed:', event);
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // F2 - Focus search
                if (e.key === 'F2') {
                    e.preventDefault();
                    const searchInput = document.querySelector(
                        'input[wire\\:model\\.live\\.debounce\\.300ms="search"]');
                    if (searchInput) {
                        searchInput.focus();
                    }
                }

                // F9 - Open payment
                if (e.key === 'F9') {
                    e.preventDefault();
                    if (typeof $wire.call === 'function') {
                        $wire.call('openPaymentModal');
                    } else {
                        $wire.openPaymentModal();
                    }
                }

                // Esc - Close modal
                if (e.key === 'Escape') {
                    if (typeof $wire.call === 'function') {
                        $wire.call('closePaymentModal');
                    } else {
                        $wire.closePaymentModal();
                    }
                }
            });
        </script>
    @endscript
</div>
