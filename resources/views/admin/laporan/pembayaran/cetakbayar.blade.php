<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">
        Laporan Pembayaran - Status: {{ ucfirst($statusPembayaran) }}
    </h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pembayaran</th>
                <th>ID Reservasi</th>
                <th>Metode Pembayaran</th>
                <th>Jumlah Pembayaran</th>
                <th>Tanggal Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayarans as $index => $pembayaran)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pembayaran->id_pembayaran }}</td>
                    <td>{{ $pembayaran->id_reservasi }}</td>
                    <td>{{ ucfirst($pembayaran->metode_pembayaran) }}</td>
                    <td>
                        @if($statusPembayaran === 'berhasil')
                            Rp {{ number_format($pembayaran->jumlah_pembayaran, 0, ',', '.') }}
                        @else
                            Rp 0
                        @endif
                    </td>
                    <td>{{ $pembayaran->tgl_pembayaran }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($statusPembayaran === 'berhasil')
        <div class="total" style="text-align: right;">
            Total Uang Pemasukan: <strong>Rp {{ number_format($totalUang, 0, ',', '.') }}</strong>
        </div>
    @else
        <div class="total" style="text-align: right;">
            Tidak ada total uang, pembayaran ini dibatalkan.
        </div>
    @endif
</body>
</html>
