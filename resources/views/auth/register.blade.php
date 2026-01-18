@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    /* Animasi Hover untuk Card */
    .register-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .register-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    /* Animasi Denyut untuk Icon User */
    .icon-box i {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    /* Efek Focus pada Input */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.1) !important;
        border: 1px solid #dc3545 !important;
    }

    /* Hover pada Tombol */
    .btn-register {
        transition: all 0.3s ease;
    }
    .btn-register:hover {
        letter-spacing: 1px;
        background-color: #a51d2a !important;
    }
</style>

<div class="container d-flex align-items-center justify-content-center py-5" style="min-height: 80vh;">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-lg overflow-hidden register-card animate__animated animate__zoomIn" style="border-radius: 20px;">
            <div class="row g-0">
                {{-- Header Card --}}
                <div class="col-12 bg-danger p-3 p-md-4 text-center text-white">
                    <div class="bg-white d-inline-block rounded-circle shadow-sm icon-box" style="width: 80px; height: 80px; line-height: 80px;">
                        <i class="fa-solid fa-user-plus text-danger fs-1" style="vertical-align: middle;"></i>
                    </div>
                    <h3 class="fw-bold mt-3 mb-1 animate__animated animate__fadeInDown animate__delay-1s">Daftar Akun Baru</h3>
                </div>

                {{-- Body Card --}}
                <div class="col-12 p-4 p-md-5 bg-white">
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        
                        {{-- Input Nama Lengkap --}}
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted px-3"><i class="fa-solid fa-id-card"></i></span>
                                <input type="text" name="name" class="form-control bg-light border-0 py-2" placeholder="Nama Anda" required>
                            </div>
                        </div>

                        {{-- Input Email --}}
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted px-3"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-0 py-2" placeholder="email@contoh.com" required>
                            </div>
                        </div>

                        {{-- Input Password --}}
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted px-3"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-0 py-2" placeholder="Minimal 8 karakter" required>
                            </div>
                        </div>

                        {{-- Button Register --}}
                        <button type="submit" class="btn btn-danger w-100 py-2 rounded-pill fw-bold shadow-sm mb-3 btn-register">
                            DAFTAR SEKARANG <i class="fa-solid fa-user-check ms-2"></i>
                        </button>

                        {{-- Link Kembali ke Login --}}
                        <div class="text-center">
                            <p class="small text-muted mb-0">Sudah punya akun? 
                                <a href="{{ route('login') }}" class="text-danger fw-bold text-decoration-none">Masuk di sini</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4 animate__animated animate__fadeInUp animate__delay-1s">
            <a href="{{ route('landing') }}" class="text-muted small text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda Utama
            </a>
        </div>
    </div>
</div>
@endsection