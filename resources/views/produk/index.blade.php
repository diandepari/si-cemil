@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    /* Background Gradasi Merah untuk Header */
    .bg-gradient-red {
        background: linear-gradient(90deg, #800000, #dc3545) !important;
        color: white !important;
    }

    /* Efek hover baris tabel agar interaktif */
    .table-hover tbody tr { transition: all 0.2s ease-in-out; }
    .table-hover tbody tr:hover { background-color: rgba(220, 53, 69, 0.05); }
    
    /* Styling khusus badge harga */
    .price-tag { background: #fff1f2; color: #e11d48; font-weight: 700; border: 1px solid #fecdd3; }
    
    /* Styling Modal & Input Group sesuai referensi gambar */
    .modal-content { border-radius: 20px; border: none; overflow: hidden; }
    .input-group-text { border-radius: 12px 0 0 12px !important; }
    .form-control-custom { border-radius: 0 12px 12px 0 !important; }
    
    /* Penyesuaian input agar mirip gambar referensi */
    .input-group-custom .input-group-text {
        background-color: #f8f9fa !important;
        border: none !important;
    }
    .input-group-custom .form-control {
        background-color: #f8f9fa !important;
        border: none !important;
        padding: 12px;
    }
</style>

<div class="container animate__animated animate__fadeIn">
    
    {{-- Notifikasi Sukses --}}
    @if(session('sukses'))
        <div class="alert alert-success border-0 shadow-sm animate__animated animate__headShake d-flex align-items-center">
            <i class="fa-solid fa-circle-check me-2 fs-5"></i> 
            <div><strong>Berhasil!</strong> {{ session('sukses') }}</div>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
        <div>
            <h2 class="fw-bold text-danger mb-1"><i class="fa-solid fa-cookie-bite me-2"></i>Daftar Cemilan</h2>
            <p class="text-muted small mb-0"><i class="fa-solid fa-info-circle me-1"></i> Kelola daftar dan harga cemilan SI-CEMIL</p>
        </div>
        <button class="btn btn-danger shadow px-4 py-2 rounded-pill animate__animated animate__bounceIn" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa-solid fa-circle-plus me-2"></i>Tambah Produk Baru
        </button>
    </div>

    {{-- Tabel Utama dengan Header Gradasi --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient-red py-3 text-center border-0">
            <h5 class="mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">
                <i class="fa-solid fa-list-check me-2"></i>Daftar Produk SI-CEMIL
            </h5>
        </div>
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small fw-bold">
                        <tr>
                            <th class="ps-4 py-3 border-0">NAMA PRODUK</th>
                            <th class="py-3 text-center border-0">HARGA /KG</th>
                            <th class="py-3 text-center border-0">STOK</th>
                            <th class="text-center py-3 border-0">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produks as $item)
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="fw-bold text-secondary fs-6">{{ $item->nama_produk }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge price-tag px-3 py-2 rounded-pill">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($item->stok < 10)
                                    <span class="badge bg-danger rounded-pill px-3 shadow-sm">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>{{ $item->stok }} pcs
                                    </span>
                                @else
                                    <span class="fw-semibold text-secondary">{{ $item->stok }} pcs</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning rounded-pill px-3 fw-bold me-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                    <i class="fa-solid fa-pen me-1"></i> Edit
                                </button>

                                <a href="{{ url('/produk/hapus/'.$item->id) }}" 
                                   class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" 
                                   onclick="return confirm('Yakin mau hapus cemilan {{ $item->nama_produk }}?')">
                                    <i class="fa-solid fa-trash me-1"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-gradient-red p-4 border-0">
                <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-plus-circle me-2"></i>Tambah Menu Wety</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('produk.simpan') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">NAMA CEMILAN</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-tag text-danger"></i></span>
                            <input type="text" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">HARGA (RP)</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-money-bill-1-wave text-success"></i></span>
                                <input type="number" name="harga" class="form-control" placeholder="15000" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">STOK AWAL</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-layer-group text-primary"></i></span>
                                <input type="number" name="stok" class="form-control" placeholder="100" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold bg-gradient-red shadow">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
@foreach($produks as $item)
<div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-warning p-4 border-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Menu: {{ $item->nama_produk }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('produk.update', $item->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">NAMA CEMILAN</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-tag text-danger"></i></span>
                            <input type="text" name="nama_produk" class="form-control" value="{{ $item->nama_produk }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">HARGA (RP)</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-money-bill-1-wave text-success"></i></span>
                                <input type="number" name="harga" class="form-control" value="{{ $item->harga }}" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">STOK</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-layer-group text-primary"></i></span>
                                <input type="number" name="stok" class="form-control" value="{{ $item->stok }}" required>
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