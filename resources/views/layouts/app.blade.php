<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-CEMIL | Wety</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    
    <style>
        body { font-family: 'Quicksand', sans-serif; background-color: #F5F5F5; overflow-x: hidden; }
        
        .sidebar, .main-content { transition: all 0.3s ease-in-out; }

        .sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #800000, #dc3545);
            color: white;
            position: fixed;
            z-index: 1000;
            left: 0;
        }

        .sidebar.toggled { margin-left: -250px; }
        .sidebar-header { padding: 30px 20px; text-align: center; }
        
        .nav-pills .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 10px;
            margin: 5px 15px;
            padding: 12px 20px;
            font-weight: 600;
        }

        .nav-pills .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }

        .nav-pills .nav-link.active {
            background: #ffc107 !important;
            color: #800000 !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .main-content {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .with-sidebar { margin-left: 250px; width: calc(100% - 250px); }
        .no-sidebar { margin-left: 0; width: 100%; }
        .main-content.toggled { margin-left: 0; width: 100%; }

        .top-bar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn-toggle { color: #800000; background: #f8f9fa; border: 1px solid #eee; }
    </style>
</head>
<body>

<div class="d-flex">
    {{-- Sidebar: Muncul jika Login DAN bukan di Landing Page --}}
    @if(Auth::check() && !Request::is('/'))
    <nav class="sidebar d-flex flex-column">
        <div class="sidebar-header">
            <h3 class="fw-bold">SI-CEMIL</h3>
            <p class="small opacity-75">Sistem Informasi Cemilan Wety</p>
        </div>

        <ul class="nav nav-pills flex-column mb-auto mt-2">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('produk.index') }}" class="nav-link {{ Request::is('produk*') ? 'active' : '' }}">
                    <i class="fa-solid fa-cookie-bite me-2"></i> Produk
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pelanggan.index') }}" class="nav-link {{ Request::is('pelanggan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users me-2"></i> Pelanggan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('transaksi.index') }}" class="nav-link {{ Request::is('transaksi*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar me-2"></i> Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('stok.index') }}" class="nav-link {{ Request::is('stok-bahan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked me-2"></i> Stok Bahan
                </a>
            </li>
        </ul>

        <div class="p-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light w-100 rounded-pill fw-bold text-danger py-2 shadow-sm">
                    <i class="fa-solid fa-power-off me-2"></i> Keluar
                </button>
            </form>
        </div>
    </nav>
    @endif

    {{-- Main Content: Margin menyesuaikan apakah ada sidebar atau tidak --}}
    <div class="main-content {{ (Auth::check() && !Request::is('/')) ? 'with-sidebar' : 'no-sidebar' }}">
        
        {{-- Top Bar --}}
        <div class="top-bar">
            <div class="d-flex align-items-center">
                {{-- Tombol hamburger hanya muncul di area admin (bukan landing) --}}
                @if(Auth::check() && !Request::is('/'))
                    <button class="btn btn-toggle rounded-3 me-3 shadow-sm" id="sidebarToggle">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                @endif
                
                {{-- Nama Sistem/Halo User --}}
                @auth
                    @if(Request::is('/'))
                        <h5 class="fw-bold mb-0 text-danger"><i class="fa-solid fa-store text-danger"></i> SI-CEMIL WETY</h5>
                    @else
                        <h5 class="fw-bold mb-0 text-secondary d-flex align-items-center">
                            Halo, {{ explode(' ', Auth::user()->name)[0] }} 
                            <span class="material-icons text-warning ms-2">front_hand</span>
                        </h5>
                    @endif
                @else
                    <h5 class="fw-bold mb-0 text-danger d-flex align-items-center">
                        <img src="{{ asset('img/logo.png') }}" 
                            alt="Logo SI-CEMIL" 
                            style="height: 30px; width: auto;" 
                            class="me-2"> SI-CEMIL WETY
                    </h5>
                @endauth
            </div>
            
            <div class="d-flex align-items-center">
                @auth
                    {{-- Badge Admin hanya muncul di area dashboard dkk --}}
                    @if(!Request::is('/'))
                        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold border border-danger-subtle">Admin Mode</span>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-danger rounded-pill px-4 fw-bold shadow-sm">
                            Ke Dashboard
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="nav-link fw-bold me-3 text-secondary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>

        {{-- Isi Konten Halaman --}}
        <div class="container-fluid px-4">
            @yield('content')
        </div>
        
        <footer class="text-center py-4 text-muted small mt-auto">
            &copy; {{ date('Y') }} SI-CEMIL Wety. Programmed by Dianita.
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebarToggle = document.querySelector('#sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');

        if (sidebarToggle && sidebar && mainContent) {
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                sidebar.classList.toggle('toggled');
                mainContent.classList.toggle('toggled');
            });
        }
    });
</script>

</body>
</html>