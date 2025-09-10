
<!DOCTYPE html>
 <html>
<head>
 <style>
        #customers {
        font-family: Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
        }

        #customers td, #customers th {
        border: 1px solid #ddd;
        padding: 8px;
        }

        #customers tr:nth-child(even){background-color: #f2f2f2;}

        #customers tr:hover {background-color: #ddd;}

        #customers th {
        padding-top: 12px;
        padding-bottom: 12px;
        text-align: left;
        background-color: #04AA6D;
        color: white;
        }
        </style>
        </head>
        <body>
    <table id="customers">
        <h1>LAPORAN PENJUALAN OBAT </h1>
  <tr>
                            <th >NO</th>
                            <th >pelanggan</th>
                            <th >nama obat</th>
                            <th >pembayaran</th>
                            <th >Tanggal Bayar</th>
                            <th >Jumlah Bayar</th>
                            <th >total harga</th>
                        </tr>
                    </thead>
                <tr>
                @php
                $no = 1;
                @endphp
                @foreach ($penjualan as $penjualanItem)
                <tr>
                    <tr>
                <td>{{ $no++     }}</td>
                <td>{{ $penjualanItem->pelanggan->nama_pelanggan }}</td>
                <td>{{ $penjualanItem->obat->nama_obat }}</td>
                <td>{{ $penjualanItem->pembayaran->role }}</td>
                <td>{{ $penjualanItem->tanggal }}</td>
                <td>{{ $penjualanItem->jumlah }}</td>
                <td>{{ $penjualanItem->total }}</td>
        </tr>
        @endforeach
    </tr>
    </table>

    </body>
    </html>
