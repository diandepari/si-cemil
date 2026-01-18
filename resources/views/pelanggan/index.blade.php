@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    /* Background Gradasi Merah Khas SI-CEMIL */
    .bg-gradient-red {
        background: linear-gradient(90deg, #800000, #dc3545) !important;
        color: white !important;
    }

    /* Efek hover baris tabel */
    .table-hover tbody tr { transition: all 0.2s ease-in-out; }
    .table-hover tbody tr:hover { background-color: rgba(220, 53, 69, 0.05); }
    
    /* Styling khusus badge telepon */
    .phone-tag { background: #ecfeff; color: #0891b2; font-weight: 700; border: 1px solid #cffafe; }
    
    /* Modal & Input Group Styling sesuai referensi sebelumnya */
    .modal-content { border-radius: 20px; border: none; overflow: hidden; }
    .input-group-custom .input-group-text {
        background-color: #f8f9fa !important;
        border: none !important;
        border-radius: 12px 0 0 12px !important;
    }
    .input-group-custom .form-control {
        background-color: #f8f9fa !important;
        border: none !important;
        padding: 12px;
        border-radius: 0 12px 12px 0 !important;
    }
    .input-group-custom textarea.form-control {
        border-radius: 0 12px 12px 12px !important;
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
            <h2 class="fw-bold text-danger mb-1"><i class="fa-solid fa-users me-2"></i>Data Pelanggan</h2>
            <p class="text-muted small mb-0"><i class="fa-solid fa-info-circle me-1"></i> Kelola daftar pelanggan setia SI-CEMIL</p>
        </div>
        <button class="btn btn-danger shadow px-4 py-2 rounded-pill animate__animated animate__bounceIn" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
            <i class="fa-solid fa-user-plus me-2"></i>Tambah Pelanggan
        </button>
    </div>

    {{-- Tabel Utama dengan Header Gradasi --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-gradient-red py-3 text-center border-0">
            <h5 class="mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">
                <i class="fa-solid fa-address-book me-2"></i>Daftar Pelanggan SI-CEMIL
            </h5>
        </div>
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small fw-bold">
                        <tr>
                            <th class="ps-4 py-3 border-0">NAMA PELANGGAN</th>
                            <th class="py-3 border-0 text-center">NO. TELEPON</th>
                            <th class="py-3 border-0">ALAMAT</th>
                            <th class="text-center py-3 border-0">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggans as $item)
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="fw-bold text-secondary fs-6">{{ $item->nama_pelanggan }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge phone-tag px-3 py-2 rounded-pill">
                                    <i class="fa-brands fa-whatsapp me-1"></i> {{ $item->telepon }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted"><i class="fa-solid fa-location-dot me-1 text-danger"></i> {{ Str::limit($item->alamat, 50) }}</small>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning rounded-pill px-3 fw-bold me-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditPelanggan{{ $item->id }}">
                                    <i class="fa-solid fa-user-pen me-1"></i> Edit
                                </button>
                                <a href="{{ url('/pelanggan/hapus/'.$item->id) }}" 
                                   class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" 
                                   onclick="return confirm('Hapus data pelanggan {{ $item->nama_pelanggan }}?')">
                                    <i class="fa-solid fa-user-minus me-1"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center p-5 text-muted">
                                <i class="fa-solid fa-face-frown fs-2 d-block mb-2"></i>
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-gradient-red p-4 border-0">
                <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-user-plus me-2"></i>Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pelanggan.simpan') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">NAMA LENGKAP</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-user text-danger"></i></span>
                            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pelanggan" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">NO. WHATSAPP / TELP</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-phone text-success"></i></span>
                            <input type="text" name="telepon" class="form-control" placeholder="Contoh: 08123456789" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ALAMAT LENGKAP</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-map-location-dot text-primary"></i></span>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold bg-gradient-red shadow">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
@foreach($pelanggans as $item)
<div class="modal fade" id="modalEditPelanggan{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-warning p-4 border-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-user-pen me-2"></i>Edit Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pelanggan.update', $item->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">NAMA LENGKAP</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-user text-danger"></i></span>
                            <input type="text" name="nama_pelanggan" class="form-control" value="{{ $item->nama_pelanggan }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">NO. WHATSAPP / TELP</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-phone text-success"></i></span>
                            <input type="text" name="telepon" class="form-control" value="{{ $item->telepon }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ALAMAT LENGKAP</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text"><i class="fa-solid fa-map-location-dot text-primary"></i></span>
                            <textarea name="alamat" class="form-control" rows="3" required>{{ $item->alamat }}</textarea>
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