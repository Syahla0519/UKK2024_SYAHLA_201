<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            background-color: #ff69b4;
            color: #ffffff;
            padding: 10px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            background-color: #ff69b4;
            color: #ffffff;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @foreach ( $penjualan as $penjualanItem )
                
            <h1>Nota Penjualan</h1>
            <p>Halo, {{ optional($penjualanItem->pelanggan)->nama_pelanggan }}</p>
            <p>Pesanan Anda:</p>
        </div>
        <table>
            <tr>
                <th>Nama</th>
                <th>User</th>
                <th>Obat</th>
                <th>Pembayaran</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Total</th>
            </tr>
            <tr>
                <td>{{ optional($penjualanItem->pelanggan)->nama_pelanggan }}</td>
                <td>{{ $penjualanItem->user->name }}</td>
                <td>{{ $penjualanItem->obat->nama_obat }}</td>
                <td>{{ $penjualanItem->pembayaran->role }}</td>
                <td>{{ \Carbon\Carbon::parse($penjualanItem->tanggal)->format('d M Y') }}</td>
                <td>{{ $penjualanItem->jumlah }}</td>
                <td>Rp. {{ number_format($penjualanItem->total, 0, ',', '.') }}</td>
            </tr>
                        @endforeach

        </table>
        <div class="footer">
            <p><b>Apotek Icikiwir</b></p>
            <p>085123123123</p>
            <p>apotekicikiwir@gmail.com</p>
        </div>
    </div>
</body>
</html>