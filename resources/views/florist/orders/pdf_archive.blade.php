<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Arsip Pesanan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #1a202c;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0 0;
            color: #718096;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        table th,
        table td {
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            text-align: left;
        }

        table th {
            background-color: #f7fafc;
            color: #4a5568;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 10px;
        }

        table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .badge {
            padding: 2px 6px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-custom {
            background-color: #faf5ff;
            color: #6b46c1;
        }

        .badge-ready {
            background-color: #ebf8ff;
            color: #2c5282;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #a0aec0;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Arsip Pesanan</h1>
        <p>TanganKita Florist</p>
        <p>Periode Export: {{ date('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Order ID</th>
                <th>Tanggal Selesai</th>
                <th>Customer</th>
                <th>Tipe</th>
                <th>Detail Produk</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->completed_at ? $order->completed_at->format('d/m/Y H:i') : '-' }}</td>
                    <td>
                        {{ $order->user ? $order->user->name : 'Guest' }}<br>
                        <span style="color: #718096; font-size: 10px;">{{ $order->user ? $order->user->email : '' }}</span>
                    </td>
                    <td>
                        @if($order->type == 'custom')
                            <span class="badge badge-custom">Custom</span>
                        @else
                            <span class="badge badge-ready">Ready Made</span>
                        @endif
                    </td>
                    <td>
                        @foreach($order->orderItems as $item)
                            <div>{{ $item->product ? $item->product->name : 'Custom Order' }} (x{{ $item->quantity }})</div>
                        @endforeach
                    </td>
                    <td class="text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right" style="font-weight: bold;">Total Pendapatan</td>
                <td class="text-right" style="font-weight: bold;">Rp
                    {{ number_format($orders->sum('total_price'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak otomatis oleh sistem pada {{ date('d M Y H:i:s') }}
    </div>
</body>

</html>