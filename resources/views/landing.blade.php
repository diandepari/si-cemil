@extends('layouts.app')

@section('content')
<style>
    /* Efek Melayang pada Gambar */
    .floating-img {
        animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
        0% { transform: translate(0, 0px); }
        50% { transform: translate(0, -20px); }
        100% { transform: translate(0, 0px); }
    }

    /* Efek Hover pada Tombol */
    .btn-hover-effect {
        transition: all 0.3s ease;
    }
    .btn-hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(220, 53, 69, 0.3) !important;
    }

    /* Animasi Gradient Teks */
    .gradient-text {
        background: linear-gradient(90deg, #dc3545, #800000);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
    }
</style>

<div class="container py-5 mt-lg-5">
    <div class="row align-items-center">
        {{-- Sisi Kiri: Teks & Info --}}
        <div class="col-lg-6 animate__animated animate__fadeInLeft">
            <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold mb-3 animate__animated animate__bounceInDelay animate__delay-1s">
                <i class="fa-solid fa-lock me-1"></i> Internal Staff Portal
            </span>
            
            <h1 class="display-4 fw-bold mb-3">
                Kelola Cemilan,<br>
                <span class="gradient-text">Tingkatkan Performa!</span>
            </h1>
            
            <p class="lead text-muted mb-4">
                Selamat datang di <strong>SI-CEMIL</strong>. Sistem ini dirancang khusus untuk memudahkan tim Admin dan Karyawan dalam memantau operasional bisnis Wety secara efisien.
            </p>
            
            <div class="d-flex gap-3">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-danger btn-lg px-5 rounded-pill shadow-sm fw-bold btn-hover-effect animate__animated animate__pulse animate__infinite">
                        Masuk Ke Sistem <i class="fa-solid fa-right-to-bracket ms-2"></i>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-danger btn-lg px-5 rounded-pill shadow-sm fw-bold btn-hover-effect">
                        Kembali Ke Dashboard <i class="fa-solid fa-gauge-high ms-2"></i>
                    </a>
                @endauth
            </div>
            
            <div class="mt-5 pt-4 border-top animate__animated animate__fadeInUp animate__delay-1s">
                <p class="small text-muted fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Panduan Keamanan:</p>
                <div class="d-flex flex-wrap gap-4 text-muted small">
                    <div class="icon-box"><i class="fa-solid fa-circle-check text-success me-1"></i> Gunakan Akun Resmi</div>
                    <div class="icon-box"><i class="fa-solid fa-shield-halved text-primary me-1"></i> Jaga Kerahasiaan Data</div>
                    <div class="icon-box"><i class="fa-solid fa-clock-rotate-left text-warning me-1"></i> Update Stok Rutin</div>
                </div>
            </div>
        </div>
        
        {{-- Sisi Kanan: Gambar dengan Animasi Melayang --}}
        <div class="col-lg-6 mt-5 mt-lg-0 text-center animate__animated animate__zoomIn animate__delay-0.5s">
            <div class="position-relative">
                {{-- Ornamen Lingkaran di Belakang Gambar (Opsional buat pemanis) --}}
                <div class="position-absolute top-50 start-50 translate-middle bg-danger opacity-10 rounded-circle" style="width: 400px; height: 400px; filter: blur(50px); z-index: -1;"></div>
                
                <img src="{{ asset('img/sicemil-wety.png') }}" 
                     class="img-fluid rounded-5 shadow-lg border floating-img" 
                     alt="Internal System" 
                     style="max-height: 450px; border: 6px solid white !important;">
            </div>
        </div>
    </div>
</div>
@endsection