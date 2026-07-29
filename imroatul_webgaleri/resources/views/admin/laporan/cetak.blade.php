<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Laporan</title>
</head>
<body>
    <a href="/laporan"><img src="{{ asset('download.jpg') }}" width="200px" alt=""></a>
    <center><h1>Laporan Transaksi</h1>
    </center>
    
    <center>
        <table style="margin-bottom: 5px;">
            <tr><td>Nama Pencetak</td><td> : {{ auth()->user()->name }}</td></tr>
            <tr><td>Tanggal Cetak</td><td> : {{ date('Y-m-d') }}</td></tr>
        </table>
        <table border="1" style="margin-bottom: 5px;width:85%">
            <tr>
                <th>No</th>
                <th>Nama Penjual</th>
                <th>Nama Pembeli</th>
                <th>Tanggal Jual</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            @foreach ($laporan as $row)
            
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->name }}</td>
                <td>{{ $row->user->name }}</td>
                <td>{{ $row->tgl_jual }}</td>
                <td>{{ number_format($total=$row->total) }}</td>
                <td>{{ $row->status }}</td>
                
            </tr>
            @endforeach
            <tr>
                <td colspan="3"><center>Total Keseluruhan</center></td>
                <td colspan="2">Rp.{{ number_format($total_seluruh) }} </td>
            </tr>
        </table>
        <table style="margin-top: 5px">
            <tr><td>Jumlah Penjual</td><td> : {{ $jual }}</td></tr>
            <tr><td>Jumlah Pembeli</td><td> : {{ $beli }}</td></tr>
            <tr><td>Jumlah Yang Jual Beli</td><td> : {{ $jualbeli }}</td></tr>
            <tr><td>Jumlah Semua</td><td> : {{ $semua }}</td></tr>
        </table>
    </center>
<script>
    window.print()
</script>
</body>
</html>