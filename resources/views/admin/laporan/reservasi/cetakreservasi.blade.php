<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Reservasi</title>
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
    </style>
</head>
<body>
    <h2 style="text-align: center;">Laporan Reservasi - Status: {{ ucfirst($statusReservasi) }}</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Nomor Kamar</th>
                <th>Type Kamar</th>
                <th>Tanggal Check-in</th>
                <th>Tanggal Check-out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservasis as $index => $reservasi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $reservasi->user->nama }}</td>
                    <td>{{ $reservasi->kamar->nomor_kamar }}</td>
                    <td>{{ $reservasi->kamar->type_kamar }}</td>
                    <td>{{ $reservasi->tgl_check_in }}</td>
                    <td>{{ $reservasi->tgl_check_out }}</td>
                    <td>{{ ucfirst($reservasi->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
