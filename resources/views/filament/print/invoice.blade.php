<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Pembelian - {{ $purchase->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            width: 210mm;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .info {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
        }
        .info-section {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            text-align: right;
            margin-top: 20px;
        }
        @media print {
            body {
                width: 210mm;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>INVOICE PEMBELIAN</h1>
        <p>APOTEK</p>
    </div>
    
    <div class="info">
        <div class="info-section">
            <p><strong>Nomor Invoice:</strong> {{ $purchase->invoice_number }}</p>
            <p><strong>Tanggal:</strong> {{ $purchase->purchase_date->format('d/m/Y') }}</p>
            <p><strong>User:</strong> {{ $purchase->user->name }}</p>
        </div>
        <div class="info-section">
            <p><strong>Supplier:</strong></p>
            <p>{{ $purchase->supplier->name }}</p>
            @if($purchase->supplier->address)
                <p>{{ $purchase->supplier->address }}</p>
            @endif
            @if($purchase->supplier->phone)
                <p>Telp: {{ $purchase->supplier->phone }}</p>
            @endif
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchase->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="total">
        <p><strong>TOTAL: Rp {{ number_format($purchase->total, 0, ',', '.') }}</strong></p>
    </div>
    
    @if($purchase->notes)
        <div style="margin-top: 20px;">
            <p><strong>Catatan:</strong></p>
            <p>{{ $purchase->notes }}</p>
        </div>
    @endif
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
