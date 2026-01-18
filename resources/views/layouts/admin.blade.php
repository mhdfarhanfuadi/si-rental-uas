<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI-RENTAL')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f0f2f5; 
            overflow-x: hidden; 
        }
        
        /* --- STYLE SIDEBAR --- */
        .sidebar {
            min-height: 100vh;
            background: #1a1a2e; /* Biru Gelap */
            color: #fff;
            width: 260px;
            position: fixed;
            top: 0; left: 0;
            z-index: 999;
            transition: all 0.3s;
        }
        .sidebar-brand {
            padding: 20px;
            font-size: 24px;
            font-weight: 700;
            color: #ff6b35; /* Oranye */
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Menu Link */
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 20px; 
            margin: 5px 10px;
            border-radius: 10px; 
            font-weight: 500;
            display: flex; 
            align-items: center; 
            text-decoration: none; 
            transition: 0.3s;
        }
        /* Efek saat menu aktif/diklik */
        .nav-link:hover, .nav-link.active {
            background-color: #ff6b35; 
            color: #fff; 
            transform: translateX(5px);
        }
        .nav-link i { margin-right: 12px; font-size: 1.2rem; }
        
        /* --- PEMBUNGKUS KONTEN UTAMA --- */
        .main-content { 
            margin-left: 260px; /* Geser konten ke kanan sebesar lebar sidebar */
            padding: 30px; 
        }

        /* Responsif di HP */
        @media (max-width: 991px) {
            .sidebar { margin-left: -260px; } /* Sembunyikan sidebar */
            .main-content { margin-left: 0; }
        }
    </style>
    
    @stack('styles')
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-compass"></i> SI-RENTAL
        </div>
        
        <div class="d-flex flex-column mt-3">
            
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            
            <p class="text-white-50 px-4 mt-3 mb-1 small">MASTER DATA</p>
            
            <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Data Barang
            </a>
            
            <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Pelanggan
            </a>

            <p class="text-white-50 px-4 mt-3 mb-1 small">TRANSAKSI</p>
            
            <a href="{{ route('rentals.create') }}" class="nav-link {{ request()->routeIs('rentals.create') ? 'active' : '' }}">
                <i class="bi bi-cart-plus"></i> Sewa Baru
            </a>
            
            <a href="{{ route('rentals.index') }}" class="nav-link {{ request()->routeIs('rentals.index') ? 'active' : '' }}">
                <i class="bi bi-arrow-repeat"></i> Pengembalian
            </a>
            
            <div class="mt-5 px-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 d-flex align-items-center justify-content-center py-2">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>