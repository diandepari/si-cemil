@extends('layouts.app')

@section('content')
<div class="container mt-2">
    {{-- Header Sapaan --}}
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h4 class="fw-bold mb-0">Selamat Datang!</h4>
            <p class="text-muted mb-0">Siap mengelola pesanan cemilan lezat hari ini?</p>
        </div>
        <div class="text-end d-none d-md-block">
            <span class="badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill border">
                <i class="fa-regular fa-calendar-check me-2 text-danger"></i> 
                {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    {{-- Branding Section --}}
    <div class="text-center py-4 animate__animated animate__zoomIn">
        <h1 class="display-4 fw-bold text-danger mb-0">SI-CEMIL</h1>
        <p class="lead text-secondary fw-medium">Sistem Kendali Produk & Penjualan Cemilan Wety</p>
        <hr class="my-3" style="border-top: 4px solid #dc3545; width: 60px; margin: auto; border-radius: 10px;">
    </div>

    {{-- Stats Cards --}}
    <div class="row mt-4 justify-content-center">
        <div class="col-md-3 mb-4">
            <div class="card card-aesthetic shadow-sm p-3 text-center border-0 rounded-4 h-100">
                <div class="bg-danger-subtle rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-cookie-bite text-danger fs-3"></i>
                </div>
                <h6 class="fw-bold text-muted text-uppercase small">Katalog Produk</h6>
                <h2 class="fw-bold text-dark">{{ \App\Models\Produk::count() }}</h2>
                <p class="text-muted small">Varian cemilan siap jual</p>
                <a href="{{ url('/produk') }}" class="btn btn-danger w-100 rounded-pill mt-auto fw-bold">Atur Produk</a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-aesthetic shadow-sm p-3 text-center border-0 rounded-4 h-100">
                <div class="bg-primary-subtle rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-face-smile text-primary fs-3"></i>
                </div>
                <h6 class="fw-bold text-muted text-uppercase small">Pelanggan</h6>
                <h2 class="fw-bold text-dark">{{ \App\Models\Pelanggan::count() }}</h2>
                <p class="text-muted small">Pelanggan setia Cemilan Wety</p>
                <a href="{{ url('/pelanggan') }}" class="btn btn-primary w-100 rounded-pill mt-auto fw-bold">Data Pelanggan</a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-aesthetic shadow-sm p-3 text-center border-0 rounded-4 h-100">
                <div class="bg-warning-subtle rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-file-invoice-dollar text-warning fs-3"></i>
                </div>
                <h6 class="fw-bold text-muted text-uppercase small">Penjualan</h6>
                <h2 class="fw-bold text-dark">{{ \App\Models\Transaksi::count() }}</h2>
                <p class="text-muted small">Pesanan yang diproses</p>
                <a href="{{ url('/transaksi') }}" class="btn btn-warning w-100 rounded-pill mt-auto fw-bold text-dark">Input Order</a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-aesthetic shadow-sm p-3 text-center border-0 rounded-4 h-100">
                <div class="bg-success-subtle rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-boxes-stacked text-success fs-3"></i>
                </div>
                <h6 class="fw-bold text-muted text-uppercase small">Stok Bahan</h6>
                <h2 class="fw-bold text-dark">{{ \App\Models\StokBahan::count() }}</h2>
                <p class="text-muted small">Persediaan bahan baku</p>
                <a href="{{ url('/stok-bahan') }}" class="btn btn-success w-100 rounded-pill mt-auto fw-bold">Cek Stok</a>
            </div>
        </div>
    </div>
</div>

<style>
    .card-aesthetic {
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
        background: #ffffff;
    }
    .card-aesthetic:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.08) !important;
    }
    .bg-danger-subtle { background-color: #ffe5e5; }
    .bg-primary-subtle { background-color: #e5f0ff; }
    .bg-warning-subtle { background-color: #fff8e5; }
    .bg-success-subtle { background-color: #e5f9e5; }
</style>
@endsection