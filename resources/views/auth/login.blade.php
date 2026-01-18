@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    /* Animasi Hover untuk Card */
    .login-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    /* Animasi Denyut untuk Icon Store */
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
    .btn-login {
        transition: all 0.3s ease;
    }
    .btn-login:hover {
        letter-spacing: 1px;
        background-color: #a51d2a !important;
    }
</style>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg overflow-hidden login-card animate__animated animate__zoomIn" style="border-radius: 20px;">
            <div class="row g-0">
                {{-- Header Card --}}
                <div class="col-12 bg-danger p-3 p-md-4 text-center text-white">
                    <div class="bg-white d-inline-block rounded-circle shadow-sm icon-box" style="width: 80px; height: 80px; line-height: 80px;">
                        <i class="fa-solid fa-store text-danger fs-1" style="vertical-align: middle;"></i>
                    </div>
                    <h3 class="fw-bold mt-3 mb-1 animate__animated animate__fadeInDown animate__delay-1s">Masuk ke SI-CEMIL</h3>
                </div>

                {{-- Body Card --}}
                <div class="col-12 p-4 p-md-5 bg-white">
                    @if(session('error'))
                        <div class="alert alert-danger border-0 small rounded-3 mb-4 animate__animated animate__headShake">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted px-3"><i class="fa-solid fa-user-tie"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-0 py-2" placeholder="admin@sicemil.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted px-3"><i class="fa-solid fa-key"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-0 py-2" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2 rounded-pill fw-bold shadow-sm mb-3 btn-login">
                            MASUK SEKARANG <i class="fa-solid fa-right-to-bracket ms-2"></i>
                        </button>

                        <div class="text-center">
                            <p class="small text-muted mb-0">Belum punya akun? 
                                <a href="{{ route('register') }}" class="text-danger fw-bold text-decoration-none">Daftar di sini</a>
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