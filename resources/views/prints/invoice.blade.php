<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $transaction->kode_invoice }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 12px;
            color: #333;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header,
        .footer {
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0;
        }

        .content {
            margin-top: 20px;
        }

        .info {
            margin-bottom: 20px;
        }

        .info table {
            width: 100%;
            border-collapse: collapse;
        }

        .info td {
            padding: 3px 0;
            vertical-align: top;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items-table th,
        .items-table td {
            border-bottom: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .items-table th {
            border-top: 1px solid #ddd;
            background-color: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .total-section {
            margin-top: 20px;
            float: right;
            width: 50%;
            max-width: 250px;
        }

        .total-section table {
            width: 100%;
        }

        .total-section td {
            padding: 4px 0;
        }

        .total-section .total-label {
            font-weight: bold;
        }

        .total-section .grand-total {
            border-top: 1px solid #333;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>INVOICE LAUNDRY</h1>
            <p>{{ $transaction->outlet->name }}</p>
            <p>{{ $transaction->outlet->alamat }}</p>
            <p>Telp: {{ $transaction->outlet->tlp }}</p>
        </div>

        <hr>

        <div class="content">
            <div class="info">
                <table>
                    <tr>
                        <td width="50%">
                            <strong>No. Invoice:</strong> {{ $transaction->kode_invoice }}<br>
                            <strong>Tanggal Masuk:</strong> {{ $transaction->created_at->format('d M Y, H:i') }}<br>
                            <strong>Batas Waktu:</strong>
                            {{ \Carbon\Carbon::parse($transaction->batas_waktu)->format('d M Y, H:i') }}<br>
                            <strong>Kasir:</strong> {{ $transaction->user->nama }}
                        </td>
                        <td width="50%">
                            <strong>Pelanggan:</strong> {{ $transaction->customer->nama }}<br>
                            <strong>Telp:</strong> {{ $transaction->customer->tlp }}<br>
                            <strong>Alamat:</strong> {{ $transaction->customer->alamat }}<br>
                            <strong>Status Pembayaran:</strong> <span
                                style="font-weight: bold;">{{ ucwords(str_replace('_', ' ', $transaction->dibayar)) }}</span>
                        </td>
                    </tr>
                </table>
            </div>

            <h4>Detail Cucian:</h4>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Paket Cucian</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $subtotal = 0; ?>
                    @foreach ($transaction->transactionDetails as $detail)
                        <?php
                        $itemSubtotal = $detail->qty * $detail->package->harga;
                        $subtotal += $itemSubtotal;
                        ?>
                        <tr>
                            <td>
                                {{ $detail->package->nama_paket }}
                                @if ($detail->keterangan)
                                    <br><small><em>({{ $detail->keterangan }})</em></small>
                                @endif
                            </td>
                            <td class="text-right">Rp {{ number_format($detail->package->harga, 0, ',', '.') }}</td>
                            <td class="text-right">{{ $detail->qty }}</td>
                            <td class="text-right">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-section">
                <table>
                    <tr>
                        <td class="total-label">Subtotal</td>
                        <td class="text-right">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Biaya Tambahan</td>
                        <td class="text-right">Rp {{ number_format($transaction->biaya_tambahan, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Diskon</td>
                        <td class="text-right">- Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Pajak</td>
                        <td class="text-right">Rp {{ number_format($transaction->pajak, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="grand-total">
                        <td class="total-label">Total Akhir</td>
                        <td class="text-right total-label">Rp
                            {{ number_format($subtotal + $transaction->biaya_tambahan - $transaction->diskon + $transaction->pajak, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="clear: both;"></div>

        <div class="footer" style="margin-top: 50px;">
            <p>Terima kasih telah menggunakan jasa kami.</p>
        </div>
    </div>
</body>

</html>
