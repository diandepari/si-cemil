<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('img/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan SI-CEMIL</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 30px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #dc3545; padding-bottom: 10px; }
        .header h1 { color: #dc3545; margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0; color: #666; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #dc3545; color: white; text-transform: uppercase; font-size: 13px; }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        
        .total-section { margin-top: 20px; text-align: right; font-weight: bold; font-size: 18px; color: #dc3545; }
        .footer { margin-top: 50px; text-align: right; font-style: italic; font-size: 12px; }
        
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">
            🖨️ Cetak Sekarang
        </button>
    </div>

    <div class="header">
        <h1>SI-CEMIL</h1>
        
        {{-- Logika keterangan filter harian/bulanan/tahunan --}}
        @if(request('start_date') && request('end_date'))
            <p>Laporan Transaksi Penjualan Periode: 
               <strong>{{ date('d/m/Y', strtotime(request('start_date'))) }} - {{ date('d/m/Y', strtotime(request('end_date'))) }}</strong>
            </p>
        @else
            <p>Laporan Transaksi Penjualan Seluruh</p>
        @endif
        
        <p>Tanggal Cetak: {{ date('d F Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah (Qty)</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($transaksis as $index => $t)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ date('d/m/Y', strtotime($t->tanggal_transaksi)) }}</td>
                <td>{{ $t->pelanggan->nama_pelanggan }}</td>
                <td>{{ $t->produk->nama_produk }}</td>
                <td>{{ $t->jumlah_beli }} pcs</td>
                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
            </tr>
            @php $grandTotal += $t->total_harga; @endphp
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        Total Pendapatan: Rp {{ number_format($grandTotal, 0, ',', '.') }}
    </div>

    <div class="footer">
        Dicetak otomatis oleh Sistem SI-CEMIL &copy; {{ date('Y') }}
    </div>

    <script>
        // window.onload = function() {
        //     window.print(); 
        // }
    </script>
</body>
</html>