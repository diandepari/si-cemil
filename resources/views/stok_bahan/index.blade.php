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
    
    /* Styling khusus badge stok */
    .stok-aman { background: #f0fdf4; color: #16a34a; font-weight: 700; border: 1px solid #dcfce7; }
    .stok-kritis { background: #fef2f2; color: #dc3545; font-weight: 700; border: 1px solid #fee2e2; }
    
    /* Modal & Input Group Styling agar konsisten dengan Transaksi */
    .modal-content { border-radius: 20px; border: none; overflow: hidden; }
    .input-group-custom .input-group-text {
        background-color: #f8f9fa !important;
        border: none !important;
        border-radius: 12px 0 0 12px !important;
        min-width: 45px;
        justify-content: center;
    }
    .input-group-custom .form-control {
        background-color: #f8f9fa !important;
        border: none !important;
        padding: 12px;
        border-radius: 0 12px 12px 0 !important;
    }

    /* Menyejajarkan vertikal semua cell */
    .table td, .table th {
        vertical-align: middle;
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

    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
        <div>
            <h2 class="fw-bold text-danger mb-1"><i class="fa-solid fa-boxes-stacked me-2"></i>Stok Bahan Baku</h2>
            <p class="text-muted small mb-0"><i class="fa-solid fa-info-circle me-1"></i> Pantau ketersediaan bahan cemilan</p>
        </div>
        <button class="btn btn-danger shadow px-4 py-2 rounded-pill animate__animated animate__bounceIn" data-bs-toggle="modal" data-bs-target="#modalTambahBahan">
            <i class="fa-solid fa-plus-circle me-2"></i>Tambah Bahan
        </button>
    </div>

    {{-- Tabel Utama --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient-red py-3 text-center border-0">
            <h5 class="mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">
                <i class="fa-solid fa-warehouse me-2"></i>Inventaris Bahan Baku
            </h5>
        </div>
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small fw-bold text-uppercase">
                        <tr>
                            {{-- ps-4 ditambahkan agar sejajar dengan posisi teks di tabel transaksi --}}
                            <th class="ps-4 py-3" style="width: 25%">Nama Bahan</th>
                            <th class="py-3 text-center">Stok</th>
                            <th class="py-3">Satuan</th>
                            <th class="py-3">Harga Beli</th>
                            <th class="py-3"><i class="fa-solid fa-calendar-check me-1"></i> Update</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bahans as $b)
                        <tr>
                            <td class="ps-4 fw-bold text-secondary">
                                {{ $b->nama_bahan }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $b->jumlah < 10 ? 'stok-kritis' : 'stok-aman' }} px-3 py-2 rounded-pill">
                                    {{ $b->jumlah }}
                                </span>
                            </td>
                            <td><span class="text-muted fw-bold">{{ $b->satuan }}</span></td>
                            <td><span class="fw-bold text-secondary">Rp{{ number_format($b->harga_beli, 0, ',', '.') }}</span></td>
                            <td class="text-muted fw-bold">{{ date('d/m/y', strtotime($b->tanggal_update)) }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-warning rounded-pill px-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditBahan{{ $b->id }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <a href="{{ url('/stok-bahan/hapus/'.$b->id) }}" 
                                       class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" 
                                       onclick="return confirm('Hapus bahan ini?')">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-5 text-muted">Belum ada data bahan baku.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambahBahan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-gradient-red p-4 border-0 text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-box-open me-2"></i>Input Bahan Baku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stok.simpan') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">NAMA BAHAN</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-tag text-danger"></i></span>
                            <input type="text" name="nama_bahan" class="form-control" placeholder="Contoh: Tepung Terigu" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">JUMLAH</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-layer-group text-primary"></i></span>
                                <input type="number" name="jumlah" class="form-control" placeholder="0" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">SATUAN</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-scale-balanced text-success"></i></span>
                                <input type="text" name="satuan" class="form-control" placeholder="Kg/Pcs" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">HARGA BELI</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-money-bill-wave text-success"></i></span>
                            <input type="number" name="harga_beli" class="form-control" placeholder="Rp" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">TANGGAL UPDATE</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-calendar-day text-info"></i></span>
                            <input type="date" name="tanggal_update" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold bg-gradient-red shadow py-3">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT --}}
@foreach($bahans as $b)
<div class="modal fade" id="modalEditBahan{{ $b->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-warning p-4 border-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-pen-nib me-2"></i>Edit Bahan Baku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stok.update', $b->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">NAMA BAHAN</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-tag text-dark"></i></span>
                            <input type="text" name="nama_bahan" class="form-control" value="{{ $b->nama_bahan }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">JUMLAH</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-layer-group text-dark"></i></span>
                                <input type="number" name="jumlah" class="form-control" value="{{ $b->jumlah }}" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold text-muted small">SATUAN</label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-solid fa-scale-balanced text-dark"></i></span>
                                <input type="text" name="satuan" class="form-control" value="{{ $b->satuan }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">HARGA BELI</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-money-bill-wave text-dark"></i></span>
                            <input type="number" name="harga_beli" class="form-control" value="{{ $b->harga_beli }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">TANGGAL UPDATE</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-calendar-day text-dark"></i></span>
                            <input type="date" name="tanggal_update" class="form-control" value="{{ $b->tanggal_update }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold text-dark shadow py-3">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection