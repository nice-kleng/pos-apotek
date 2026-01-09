<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Penjualan - {{ $sale->invoice_number }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .info {
            margin: 5px 0;
        }
        .items {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 10px 0;
            margin: 10px 0;
        }
        .item {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        .total {
            text-align: right;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
        }
        @media print {
            body {
                width: 80mm;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>APOTEK</h2>
        <p>Jl. Contoh No. 123<br>Telp: 021-12345678</p>
    </div>
    
    <div class="info">
        <p><strong>Invoice:</strong> {{ $sale->invoice_number }}</p>
        <p><strong>Tanggal:</strong> {{ $sale->sale_date->format('d/m/Y H:i') }}</p>
        <p><strong>Kasir:</strong> {{ $sale->user->name }}</p>
    </div>
    
    <div class="items">
        @foreach($sale->items as $item)
            <div class="item">
                <div>
                    <div>{{ $item->product->name }}</div>
                    <div style="font-size: 10px;">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <div>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
            </div>
        @endforeach
    </div>
    
    <div class="total">
        <p>Subtotal: Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</p>
        @if($sale->discount > 0)
            <p>Diskon: Rp {{ number_format($sale->discount, 0, ',', '.') }}</p>
        @endif
        @if($sale->tax > 0)
            <p>Pajak: Rp {{ number_format($sale->tax, 0, ',', '.') }}</p>
        @endif
        <p><strong>TOTAL: Rp {{ number_format($sale->total, 0, ',', '.') }}</strong></p>
        <p>Bayar: Rp {{ number_format($sale->paid, 0, ',', '.') }}</p>
        <p><strong>Kembalian: Rp {{ number_format($sale->change, 0, ',', '.') }}</strong></p>
    </div>
    
    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>{{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
