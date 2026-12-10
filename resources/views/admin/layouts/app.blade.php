<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Lensa Alam Indonesia')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --forest-deep: #081c15;
            --forest-primary: #1b4332;
            --forest-emerald: #2d6a4f;
            --forest-sage: #52b788;
            --forest-light: #d8f3dc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f6f4;
            color: #1f2937;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 265px;
            background-color: var(--forest-deep);
            color: #ffffff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.5rem 1.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-nav {
            padding: 1rem 0.85rem;
            flex-grow: 1;
        }

        .sidebar-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.45);
            padding: 0.5rem 0.75rem 0.35rem;
            font-weight: 700;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background: rgba(82, 183, 136, 0.14);
            color: #ffffff;
        }

        .sidebar-link.active {
            background: var(--forest-emerald);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(45, 106, 79, 0.35);
        }

        .admin-main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.9rem 1.5rem;
        }

        .admin-content {
            padding: 1.5rem;
            flex-grow: 1;
        }

        .card-clean {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 14px rgba(0, 0, 0, 0.04);
        }

        .btn-forest {
            background-color: var(--forest-primary);
            border-color: var(--forest-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 9px;
        }

        .btn-forest:hover {
            background-color: var(--forest-emerald);
            border-color: var(--forest-emerald);
            color: #ffffff;
        }

        .thumb-preview {
            width: 64px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                display: none;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
<div class="admin-wrapper">
    <!-- Desktop Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2">
                <i class="bi bi-camera2 fs-4" style="color: var(--forest-sage)"></i>
                <div>
                    <div class="fw-bold lh-sm">Lensa Alam</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Administrator Panel</small>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-label">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="sidebar-label mt-3">Kelola Konten (CRUD)</div>
            <a href="{{ route('admin.photos.index') }}" class="sidebar-link {{ request()->routeIs('admin.photos.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i> Galeri Foto
            </a>
            <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="bi bi-newspaper"></i> Artikel &amp; Berita
            </a>
            <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check"></i> Produk &amp; Layanan
            </a>
            <a href="{{ route('admin.company-profiles.index') }}" class="sidebar-link {{ request()->routeIs('admin.company-profiles.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Profil Perusahaan
            </a>

            <div class="sidebar-label mt-3">Laporan &amp; Sistem</div>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf"></i> Laporan PDF
            </a>
            <a href="{{ route('photos.index') }}" target="_blank" class="sidebar-link">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Website
            </a>
        </nav>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" style="background-color: var(--forest-deep) !important;">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <h5 class="offcanvas-title fw-bold">
                <i class="bi bi-camera2 me-2" style="color: var(--forest-sage)"></i> Lensa Alam Admin
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div class="flex-grow-1">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="{{ route('admin.photos.index') }}" class="sidebar-link {{ request()->routeIs('admin.photos.*') ? 'active' : '' }}"><i class="bi bi-images"></i> Galeri Foto</a>
                <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> Artikel &amp; Berita</a>
                <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="bi bi-bag-check"></i> Produk &amp; Layanan</a>
                <a href="{{ route('admin.company-profiles.index') }}" class="sidebar-link {{ request()->routeIs('admin.company-profiles.*') ? 'active' : '' }}"><i class="bi bi-building"></i> Profil Perusahaan</a>
                <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-pdf"></i> Laporan PDF</a>
                <a href="{{ route('photos.index') }}" target="_blank" class="sidebar-link"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <header class="admin-topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none sm-block d-sm-block">
                    <div class="small fw-semibold text-dark">{{ session('admin_name', 'Administrator') }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ session('admin_email') }}</div>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                     style="width: 38px; height: 38px; background: var(--forest-primary);">
                    {{ strtoupper(substr(session('admin_name', 'A'), 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
