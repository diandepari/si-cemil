@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    /* Background Gradasi Merah SI-CEMIL */
    .bg-gradient-red {
        background: linear-gradient(90deg, #800000, #dc3545) !important;
        color: white !important;
    }

    /* Hover baris tabel */
    .table-hover tbody tr { transition: all 0.2s ease-in-out; }
    .table-hover tbody tr:hover { background-color: rgba(220, 53, 69, 0.05); }
    
    /* Badge khusus untuk Harga & Qty */
    .price-tag { background: #f0fdf4; color: #16a34a; font-weight: 700; border: 1px solid #dcfce7; }
    .qty-tag { background: #fdf2f8; color: #db2777; font-weight: 700; border: 1px solid #fce7f3; }
    
    /* Modal & Input Group Styling */
    .modal-content { border-radius: 20px; border: none; overflow: hidden; }
    .input-group-custom .input-group-text {
        background-color: #f8f9fa !important;
        border: none !important;
        border-radius: 12px 0 0 12px !important;
        min-width: 45px;
        justify-content: center;
    }
    .input-group-custom .form-control, .input-group-custom .form-select {
        background-color: #f8f9fa !important;
        border: none !important;
        padding: 12px;
        border-radius: 0 12px 12px 0 !important;
    }

    /* Menyejajarkan vertikal semua cell */
    .table td, .table th {
        vertical-align: middle;
    }

    /* Gaya tambahan untuk form filter */
    .filter-card {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #eee;
    }
</style>

<div class="container animate__animated animate__fadeIn">
    
    {{-- Notifikasi --}}
    @if(session('sukses'))
        <div class="alert alert-success border-0 shadow-sm animate__animated animate__headShake d-flex align-items-center">
            <i class="fa-solid fa-circle-check me-2 fs-5"></i> 
            <div><strong>Berhasil!</strong> {{ session('sukses') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center">
            <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i> 
            <div><strong>Gagal!</strong> {{ session('error') }}</div>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
        <div>
            <h2 class="fw-bold text-danger mb-1"><i class="fa-solid fa-file-invoice-dollar me-2"></i>Transaksi Penjualan</h2>
            <p class="text-muted small mb-0"><i class="fa-solid fa-info-circle me-1"></i> Catat dan kelola setiap pesanan pelanggan</p>
        </div>
        <div class="d-flex gap-2">
            {{-- Tombol Cetak Laporan (Sekarang Dinamis mengikuti Filter) --}}
            <a href="{{ url('/transaksi/cetak-semua?start_date='.request('start_date').'&end_date='.request('end_date')) }}" class="btn btn-outline-danger shadow-sm px-4 py-2 rounded-pill fw-bold" target="_blank">
                <i class="fa-solid fa-print me-2"></i> Cetak Laporan
            </a>
            {{-- Tombol Tambah --}}
            <button class="btn btn-danger shadow px-4 py-2 rounded-pill animate__animated animate__bounceIn" data-bs-toggle="modal" data-bs-target="#modalTransaksi">
                <i class="fa-solid fa-plus-circle me-2"></i> Tambah Transaksi
            </button>
        </div>
    </div>

    {{-- BAGIAN FILTER TANGGAL --}}
    <div class="card filter-card shadow-sm mb-4 border-0">
        <div class="card-body p-3">
            <form action="{{ url('/transaksi') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">DARI TANGGAL</label>
                    <input type="date" name="start_date" class="form-control border-0 bg-light rounded-3" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">SAMPAI TANGGAL</label>
                    <input type="date" name="end_date" class="form-control border-0 bg-light rounded-3" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-danger w-100 rounded-3 fw-bold">
                        <i class="fa-solid fa-filter me-2"></i> Filter
                    </button>
                    <a href="{{ url('/transaksi') }}" class="btn btn-light w-100 rounded-3 fw-bold border">
                        <i class="fa-solid fa-arrows-rotate me-2"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Utama --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient-red py-3 text-center border-0">
            <h5 class="mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">
                <i class="fa-solid fa-receipt me-2"></i>Catatan Pesanan SI-CEMIL
            </h5>
        </div>
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small fw-bold text-uppercase">
                        <tr>
                            <th class="ps-4 py-3"><i class="fa-solid fa-calendar-day me-1"></i> Tanggal</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Produk</th>
                            <th class="py-3 text-center">Qty</th>
                            <th class="py-3 text-center">Total</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $t)
                        <tr>
                            <td class="ps-4 text-muted small">
                                {{ date('d/m/y', strtotime($t->tanggal_transaksi)) }}
                            </td>
                            <td class="fw-bold text-secondary">
                                {{ $t->pelanggan->nama_pelanggan }}
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-2 fw-bold">
                                    {{ $t->produk->nama_produk }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge qty-tag px-3 py-2 rounded-pill">{{ $t->jumlah_beli }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge price-tag px-3 py-2 rounded-pill">
                                    Rp{{ number_format($t->total_harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ url('/transaksi/cetak/'.$t->id) }}" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm" target="_blank">
                                        <i class="fa-solid fa-print"></i> Cetak
                                    </a>
                                    <button class="btn btn-sm btn-warning rounded-pill px-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditTransaksi{{ $t->id }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <a href="{{ url('/transaksi/hapus/'.$t->id) }}" 
                                       class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" 
                                       onclick="return confirm('Hapus transaksi ini?')">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5 text-muted">Data transaksi tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH (Sesuai kode asli kamu) --}}
<div class="modal fade" id="modalTransaksi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-gradient-red p-4 border-0 text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-cart-plus me-2"></i>Input Pesanan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transaksi.simpan') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">PILIH PELANGGAN</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-users text-danger"></i></span>
                            <select name="pelanggan_id" class="form-select" required>
                                <option value="">Cari Pelanggan...</option>
                                @foreach($pelanggans as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_pelanggan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">PILIH PRODUK</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-cookie text-warning"></i></span>
                            <select name="produk_id" class="form-select" required>
                                <option value="">Cari Produk...</option>
                                @foreach($produks as $pr)
                                    <option value="{{ $pr->id }}">{{ $pr->nama_produk }} (Stok: {{ $pr->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">JUMLAH BELI</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-layer-group text-primary"></i></span>
                                <input type="number" name="jumlah_beli" class="form-control" min="1" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">TANGGAL</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-calendar-day text-success"></i></span>
                                <input type="date" name="tanggal_transaksi" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold bg-gradient-red shadow">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT (Sesuai kode asli kamu) --}}
@foreach($transaksis as $t)
<div class="modal fade" id="modalEditTransaksi{{ $t->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-warning p-4 border-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-pen-nib me-2"></i>Edit Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transaksi.update', $t->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">PELANGGAN</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-users text-danger"></i></span>
                            <select name="pelanggan_id" class="form-select" required>
                                @foreach($pelanggans as $p)
                                    <option value="{{ $p->id }}" {{ $t->pelanggan_id == $p->id ? 'selected' : '' }}>{{ $p->nama_pelanggan }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">PRODUK</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-cookie text-warning"></i></span>
                            <select name="produk_id" class="form-select" required>
                                @foreach($produks as $pr)
                                    <option value="{{ $pr->id }}" {{ $t->produk_id == $pr->id ? 'selected' : '' }}>{{ $pr->nama_produk }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">QTY</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-layer-group text-primary"></i></span>
                                <input type="number" name="jumlah_beli" class="form-control" value="{{ $t->jumlah_beli }}" min="1" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">TANGGAL</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-calendar-day text-success"></i></span>
                                <input type="date" name="tanggal_transaksi" class="form-control" value="{{ $t->tanggal_transaksi }}" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning px-4 rounded-pill fw-bold text-dark shadow">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection