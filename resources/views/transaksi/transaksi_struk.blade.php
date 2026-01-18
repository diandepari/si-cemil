<!DOCTYPE html>
<html>
<head>
    <title>Struk SI-CEMIL</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('img/logo.png') }}">
    
    <style>
        body { width: 80mm; font-family: monospace; padding: 5mm; }
        .text-center { text-align: center; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h3>SI-CEMIL</h3>
        <p>Terima Kasih Atas Pesanan Anda</p>
    </div>
    <div class="line"></div>
    <p>Tgl: {{ $t->tanggal_transaksi }}</p>
    <p>Plg: {{ $t->pelanggan->nama_pelanggan }}</p>
    <div class="line"></div>
    <table>
        <tr>
            <td>{{ $t->produk->nama_produk }}</td>
            <td>{{ $t->jumlah_beli }}x</td>
            <td align="right">{{ number_format($t->total_harga) }}</td>
        </tr>
    </table>
    <div class="line"></div>
    <p align="right"><strong>TOTAL: Rp {{ number_format($t->total_harga) }}</strong></p>
</body>
</html>