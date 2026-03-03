{{-- resources/views/partials/navbar.blade.php --}}

<!-- Tambahkan Font Awesome untuk icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container-fluid px-4">
        <!-- LOGO di POJOK KIRI -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('beranda') }}">
            <div class="logo-container me-3">
                <img src="{{ asset('img/logosaja.png') }}" alt="MI AL-HUDA CITATAH" class="logo-img">
            </div>
            <div class="brand-text">
                <div class="brand-main">MI AL-HUDA</div>
                <div class="brand-subtitle">CITATAH</div>
            </div>
        </a>

        <!-- TOGGLER untuk Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- KONTEN MENU di TENGAH -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <!-- BERANDA -->
                <li class="nav-item mx-1">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" 
                       href="{{ route('beranda') }}">
                        <i class="fas fa-home me-1"></i> Beranda
                    </a>
                </li>

                <!-- Profile Sekolah -->
                <li class="nav-item mx-1">
                    <a class="nav-link {{ request()->routeIs('profile-sekolah.*') ? 'active' : '' }}" 
                       href="{{ route('profile-sekolah.index') }}">
                        <i class="fas fa-school me-1"></i> Profile Sekolah
                    </a>
                </li>

                <!-- Profile Guru -->
                <li class="nav-item mx-1">
                    <a class="nav-link {{ request()->routeIs('profile-guru.*') ? 'active' : '' }}" 
                       href="{{ route('profile-guru.index') }}">
                        <i class="fas fa-chalkboard-teacher me-1"></i> Profile Guru
                    </a>
                </li>

                <!-- Kegiatan -->
                <li class="nav-item dropdown mx-1">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}" 
                       href="javascript:void(0)" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-running me-1"></i> Kegiatan
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('kegiatan.ekstrakulikuler') ? 'active' : '' }}" 
                               href="{{ route('kegiatan.ekstrakulikuler') }}">
                                <i class="fas fa-futbol me-2"></i> Ekstrakulikuler
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('kegiatan.program-unggulan') ? 'active' : '' }}" 
                               href="{{ route('kegiatan.program-unggulan') }}">
                                <i class="fas fa-trophy me-2"></i> Program Unggulan
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Berita -->
                <li class="nav-item mx-1">
                    <a class="nav-link {{ request()->routeIs('berita') ? 'active' : '' }}" 
                       href="{{ route('berita') }}">
                        <i class="fas fa-newspaper me-1"></i> Berita
                    </a>
                </li>
                
                <!-- PPDB -->
                <li class="nav-item mx-1">
                    <a class="nav-link {{ request()->routeIs('ppdb') ? 'active' : '' }}" 
                       href="{{ route('ppdb') }}">
                        <i class="fas fa-user-plus me-1"></i> PPDB
                    </a>
                </li>
                
                <!-- Kontak -->
                <li class="nav-item mx-1">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" 
                       href="{{ route('kontak') }}">
                        <i class="fas fa-address-book me-1"></i> Kontak
                    </a>
                </li>
            </ul>
        </div>

        <!-- LOGIN ADMIN di POJOK KANAN -->
        <div class="d-none d-lg-flex align-items-center">
            <a class="btn btn-hijau {{ request()->is('admin*') ? 'active' : '' }}" 
               href="{{ url('/admin') }}">
                <i class="fas fa-sign-in-alt me-1"></i> Login Admin
            </a>
        </div>

        <!-- LOGIN untuk Mobile (dalam collapse) -->
        <div class="d-lg-none">
            <a class="btn btn-hijau w-100 mt-2 {{ request()->is('admin*') ? 'active' : '' }}" 
               href="{{ url('/admin') }}">
                <i class="fas fa-sign-in-alt me-1"></i> Login Admin
            </a>
        </div>
    </div>
</nav>

<style>
    /* VARIABEL WARNA */
    :root {
        --hijau-tua: #1a5f2e;
        --hijau-sedang: #27ae60;
        --hijau-muda: #2ecc71;
        --hijau-pastel: #e8f5e9;
    }
    
    /* NAVBAR */
    .navbar {
        padding: 0;
        min-height: 70px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        position: relative;
        z-index: 1200;
    }

    
    .container-fluid {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    /* LOGO di POJOK KIRI */
    .logo-img {
        height: 50px;
        width: 50px;
        object-fit: cover;
    }

    .brand-main {
        font-size: 22px;
        color: var(--hijau-tua);
        font-weight: bold;
        line-height: 1.1;
    }

    .brand-subtitle {
        font-size: 16px;
        color: var(--hijau-sedang);
        font-weight: 500;
        line-height: 1.1;
    }
    
    /* MENU di TENGAH - FIX TENGAH */
    .navbar-collapse.justify-content-center {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
    }
    
    .navbar-nav {
        display: flex;
        align-items: center;
    }
    
    .nav-link {
        color: #333 !important;
        font-weight: 500;
        padding: 10px 15px !important;
        border-radius: 6px;
        transition: all 0.3s;
        font-size: 16px;
        display: flex;
        align-items: center;
        white-space: nowrap;
    }
    
    .nav-link:hover {
        background-color: var(--hijau-pastel);
        color: var(--hijau-tua) !important;
    }
    
    .nav-link.active {
        background-color: var(--hijau-tua);
        color: white !important;
    }
    
    .nav-link i {
        font-size: 16px;
    }
    
    /* DROPDOWN */
    .dropdown-menu {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        padding: 10px 0;
        min-width: 220px;
        z-index: 1100;
    }
    
    .dropdown-item {
        padding: 10px 15px !important;
        color: #333;
        border-radius: 4px;
        margin: 3px 10px;
        transition: all 0.2s;
        font-size: 15px;
        display: flex;
        align-items: center;
    }
    
    .dropdown-item:hover {
        background-color: var(--hijau-pastel);
        color: var(--hijau-tua);
    }
    
    .dropdown-item.active {
        background-color: var(--hijau-tua);
        color: white;
    }
    
    .dropdown-item i {
        font-size: 15px;
        width: 20px;
    }
    
    /* LOGIN di POJOK KANAN */
    .btn-hijau {
        background-color: var(--hijau-tua);
        border: none;
        color: white !important;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 16px;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
    }
    
    .btn-hijau:hover {
        background-color: var(--hijau-sedang);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 95, 46, 0.2);
    }
    
    .btn-hijau.active {
        background-color: var(--hijau-sedang);
    }
    
    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .navbar-collapse.justify-content-center {
            position: relative;
            left: 0;
            transform: none;
            margin: 0 auto;
        }
        
        .nav-link {
            padding: 8px 12px !important;
            font-size: 15px;
        }
        
        .brand-main {
            font-size: 20px;
        }

        .brand-subtitle {
            font-size: 14px;
        }
    }
    
    @media (max-width: 992px) {
        .navbar-collapse.justify-content-center {
            position: static;
            width: 100%;
            margin: 15px 0;
        }
        
        .navbar-nav {
            flex-direction: column;
            width: 100%;
            margin: 0 !important;
        }
        
        .nav-item {
            width: 100%;
            margin: 5px 0 !important;
        }
        
        .nav-link {
            padding: 12px 15px !important;
            font-size: 16px;
            justify-content: center;
        }
        
        .dropdown-menu {
            margin-left: 20px;
            margin-top: 5px;
            border: none;
            box-shadow: none;
        }
        
        .btn-hijau {
            margin-top: 10px;
            width: 100%;
            justify-content: center;
        }
        
        .brand-main {
            font-size: 18px;
        }

        .brand-subtitle {
            font-size: 13px;
        }
    }
    
    @media (max-width: 768px) {
        .logo-img {
            height: 45px;
            width: 45px;
        }

        .brand-main {
            font-size: 16px;
        }

        .brand-subtitle {
            font-size: 12px;
        }
        
        .btn-hijau {
            font-size: 15px;
            padding: 8px 15px;
        }
    }
</style>



