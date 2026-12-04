<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kelurahan - SIP-UMKM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            height: auto;
            overflow-x: hidden;
            overflow-y: auto;
            font-family: 'Inter', sans-serif;
            background: #F1F6FE;
            color: #152D4D;
        }

        .app-shell {
            display: flex;
            width: 100%;
            min-height: 100vh;
            height: auto;
            overflow: visible;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            padding: 20px 18px;
            background: linear-gradient(180deg, #103F88 0%, #072451 100%);
            color: white;
            display: flex;
            flex-direction: column;
            gap: 24px;
            overflow-y: auto;
            z-index: 1100;
            transition: transform .3s ease, visibility .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 3px;
            flex-shrink: 0;
        }

        .brand-fallback {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 8px;
            background: white;
            color: #103F88;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .brand-caption {
            font-size: 11px;
            color: #C6D7F0;
        }

        .sidebar-close {
            display: none;
            margin-left: auto;
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 7px;
            background: rgba(255,255,255,.08);
            color: white;
            font-size: 17px;
            cursor: pointer;
        }

        .sidebar-close:hover {
            background: #2864C7;
        }

        .menu-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-label {
            font-size: 10px;
            color: #9DB7DD;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 0 0 5px 10px;
        }

        .menu-link {
            height: 43px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            border-radius: 7px;
            color: #D4E1F4;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .menu-link i {
            font-size: 17px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #2864C7;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border: 1px solid rgba(255,255,255,.17);
            border-radius: 8px;
            background: rgba(255,255,255,.08);
            min-height: 56px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #D8E8FF;
            color: #103F88;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 11px;
            font-weight: 700;
            color: white;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-role {
            font-size: 10px;
            color: #BDD0EC;
            margin-top: 3px;
        }

        /* OVERLAY SIDEBAR */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(8,25,48,.55);
            z-index: 1050;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* AREA UTAMA */
        .main-area {
            width: calc(100% - 250px);
            min-height: 100vh;
            height: auto;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: visible;
        }

        /* TOPBAR */
        .topbar {
            position: fixed;
            top: 0;
            right: 0;
            width: calc(100% - 250px);
            height: 60px;
            min-height: 60px;
            padding: 0 24px;
            background: white;
            border-bottom: 1px solid #E5ECF5;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 20px;
            z-index: 1000;
            flex-shrink: 0;
        }

        .topbar-left {
            display: none;
            align-items: center;
            gap: 10px;
        }

        .sidebar-toggle {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #DFE7F1;
            border-radius: 7px;
            background: white;
            color: #19324F;
            font-size: 21px;
            cursor: pointer;
        }

        .sidebar-toggle:hover {
            background: #F1F6FE;
        }

        .topbar-brand {
            font-size: 14px;
            font-weight: 800;
            color: #103F88;
            letter-spacing: .2px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .topbar-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #EAF2FF;
            color: #2864C7;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .topbar-user-name {
            font-size: 11px;
            font-weight: 700;
            color: #152D4D;
        }

        .topbar-user-role {
            font-size: 10px;
            color: #8194AC;
        }

        .logout-button {
            border: 1px solid #DFE7F1;
            background: white;
            color: #526B88;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .logout-button:hover {
            background: #FFF1F1;
            color: #D33;
        }

        /* KONTEN */
        .main-content {
            flex: 1;
            min-height: auto;
            margin-top: 60px;
            padding: 24px;
            overflow: visible;
        }

        .page-heading {
            min-height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            line-height: 34px;
            color: #152D4D;
        }

        .page-description {
            font-size: 13px;
            line-height: 18px;
            color: #7B8DA5;
            margin-top: 8px;
        }

        /* PANEL INFORMASI */
        .info-panel {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 18px;
            margin-bottom: 20px;
            border: 1px solid #D9E8FC;
            border-radius: 9px;
            background: #EAF2FF;
            color: #527BB3;
            font-size: 12px;
            line-height: 1.7;
        }

        .info-panel i {
            font-size: 18px;
            margin-top: 1px;
        }

        /* RINGKASAN */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .summary-card {
            min-height: 112px;
            padding: 18px;
            background: #FFFFFF;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            min-width: 46px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 9px;
            background: #EAF2FF;
            color: #1054B9;
            font-size: 22px;
        }

        .summary-icon.green {
            background: #E7F8EF;
            color: #218653;
        }

        .summary-icon.orange {
            background: #FFF3E3;
            color: #D58A2A;
        }

        .summary-label {
            font-size: 12px;
            color: #7B8DA5;
            margin-bottom: 7px;
        }

        .summary-value {
            font-size: 23px;
            font-weight: 700;
            color: #152D4D;
        }

        .summary-caption {
            font-size: 10px;
            color: #7B8DA5;
            margin-top: 3px;
        }

        /* PANEL TABEL */
        .table-panel {
            width: 100%;
            padding: 20px;
            background: #FFFFFF;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
        }

        .panel-heading {
            margin-bottom: 17px;
        }

        .panel-title {
            font-size: 15px;
            font-weight: 700;
            color: #152D4D;
        }

        .panel-subtitle {
            margin-top: 5px;
            font-size: 11px;
            color: #7B8DA5;
        }

        /* PENCARIAN */
        .search-data {
            width: 100%;
            max-width: 420px;
            height: 40px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            color: #7B8DA5;
            margin-bottom: 16px;
        }

        .search-data input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 13px;
            color: #152D4D;
        }

        .search-data input::placeholder {
            color: #7B8DA5;
        }

        /* INFORMASI DATA */
        .table-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 30px;
            margin-bottom: 12px;
        }

        .per-page,
        .pagination-info {
            color: #7B8DA5;
            font-size: 12px;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .monitoring-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        .monitoring-table th {
            height: 42px;
            padding: 0 12px;
            background: #EAF2FF;
            color: #41648F;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .monitoring-table td {
            min-height: 60px;
            padding: 12px;
            border-bottom: 1px solid #DFE7F1;
            color: #152D4D;
            font-size: 12px;
            vertical-align: middle;
        }

        .monitoring-table tbody tr:last-child td {
            border-bottom: none;
        }

        .number-cell {
            width: 50px;
            color: #7B8DA5 !important;
        }

        .kelurahan-name {
            font-weight: 700;
            font-size: 13px;
        }

        .target-number {
            font-weight: 600;
        }

        /* PROGRESS */
        .progress-wrapper {
            min-width: 150px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 7px;
            font-size: 11px;
        }

        .progress-percent {
            font-weight: 700;
            color: #1054B9;
        }

        .progress {
            height: 7px;
            border-radius: 10px;
            background: #EAF2FF;
        }

        .progress-bar {
            border-radius: 10px;
            background: #1054B9;
        }

        .progress-bar.complete {
            background: #218653;
        }

        /* STATUS */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-complete {
            background: #E7F8EF;
            color: #218653;
        }

        .status-progress {
            background: #EAF2FF;
            color: #1054B9;
        }

        .status-empty {
            background: #FFF3E3;
            color: #B87920;
        }

        .empty-row {
            height: 120px;
            text-align: center;
            color: #7B8DA5 !important;
        }

        /* PAGINATION */
        .pagination-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .pagination .page-link {
            min-width: 30px;
            height: 30px;
            padding: 5px 9px;
            border: none;
            border-radius: 6px;
            color: #7B8DA5;
            font-size: 12px;
            text-align: center;
        }

        .pagination .page-item.active .page-link {
            background: #1054B9;
            color: #FFFFFF;
        }

        .pagination .page-item.disabled .page-link {
            color: #B8C5D5;
            background: transparent;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 1100px) {
            .sidebar {
                width: 220px;
            }

            .main-area {
                width: calc(100% - 220px);
                margin-left: 220px;
            }

            .topbar {
                width: calc(100% - 220px);
            }

            .main-content {
                padding: 20px;
            }
        }

        @media (max-width: 900px) {
            .main-content {
                padding: 18px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 700px) {
            .sidebar {
                width: 270px;
                max-width: 85%;
                height: 100vh;
                padding: 20px 18px;
                align-items: stretch;
                transform: translateX(-105%);
                visibility: hidden;
                transition: transform .3s ease, visibility .3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
                visibility: visible;
            }

            .brand {
                justify-content: flex-start;
            }

            .brand > div:last-child,
            .menu-label,
            .menu-link span,
            .sidebar-user > div:last-child {
                display: block;
            }

            .menu-link {
                width: 100%;
                justify-content: flex-start;
                padding: 0 12px;
            }

            .sidebar-user {
                justify-content: flex-start;
                padding: 10px;
            }

            .sidebar-close {
                display: flex;
            }

            .main-area {
                width: 100%;
                min-height: 100vh;
                height: auto;
                margin-left: 0;
                overflow: visible;
            }

            .topbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                height: 54px;
                min-height: 54px;
                padding: 0 14px;
                justify-content: space-between;
                z-index: 1000;
            }

            .topbar-left {
                display: flex;
            }

            .topbar-user > div:last-child {
                display: none;
            }

            .topbar-right {
                gap: 7px;
            }

            .main-content {
                margin-top: 54px;
                padding: 14px;
                overflow: visible;
                min-height: auto;
            }

            .page-title {
                font-size: 21px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .table-panel {
                padding: 14px;
            }

            .table-info-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 7px;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            @if(file_exists(public_path('images/logo-walantaka.png')))
                <img
                    src="{{ asset('images/logo-walantaka.png') }}"
                    class="brand-logo"
                    alt="Logo Kecamatan Walantaka"
                >
            @else
                <div class="brand-fallback">
                    <i class="bi bi-building"></i>
                </div>
            @endif

            <div>
                <div class="brand-name">SIP-UMKM</div>
                <div class="brand-caption">Kecamatan Walantaka</div>
            </div>

            <button
                type="button"
                class="sidebar-close"
                id="sidebarClose"
                aria-label="Tutup menu"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="menu-group">
            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('data-umkm.index') }}" class="menu-link">
                <i class="bi bi-archive"></i>
                <span>Arsip Data UMKM</span>
            </a>

            <a href="{{ route('data-kelurahan.index') }}" class="menu-link active">
                <i class="bi bi-buildings"></i>
                <span>Monitoring Kelurahan</span>
            </a>

            <a href="{{ route('laporan.index') }}" class="menu-link">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan Rekapitulasi</span>
            </a>
        </div>

        <div class="menu-group">
            <div class="menu-label">LAINNYA</div>

            @if(auth()->user()->role === 'Ketua PMK')
                <a href="{{ route('pengaturan.index') }}" class="menu-link">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan</span>
                </a>
            @endif

        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-user">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                </div>

                <div style="min-width:0">
                    <div class="user-name">
                        {{ auth()->user()->nama ?? 'Pengguna' }}
                    </div>

                    <div class="user-role">
                        {{ auth()->user()->role ?? 'Administrator' }}
                    </div>
                </div>

            </div>
        </div>

    </aside>

    <!-- OVERLAY SIDEBAR MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- AREA UTAMA -->
    <div class="main-area">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">
                <button
                    type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Buka menu"
                    aria-controls="sidebar"
                    aria-expanded="false"
                >
                    <i class="bi bi-list"></i>
                </button>

                <span class="topbar-brand">SIP-UMKM</span>
            </div>

            <div class="topbar-right">

                <div class="topbar-user">

                    <div class="topbar-avatar">
                        <i class="bi bi-person"></i>
                    </div>

                    <div>
                        <div class="topbar-user-name">
                            {{ auth()->user()->nama ?? 'Pengguna' }}
                        </div>

                        <div class="topbar-user-role">
                            {{ auth()->user()->role ?? 'Administrator' }}
                        </div>
                    </div>

                </div>

                <!-- TOMBOL LOGOUT: MEMBUKA MODAL KONFIRMASI -->
                <button
                    type="button"
                    class="logout-button"
                    data-bs-toggle="modal"
                    data-bs-target="#modalLogout"
                >
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </button>

            </div>

        </header>

        <!-- KONTEN -->
        <main class="main-content">

            <!-- JUDUL -->
            <div class="page-heading">
                <div>
                    <h1 class="page-title">Monitoring Kelurahan</h1>
                </div>
            </div>

            <!-- RINGKASAN -->
            <section class="summary-grid">

                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <div>
                        <div class="summary-label">
                            Total Kelurahan
                        </div>

                        <div class="summary-value">
                            {{ number_format($totalKelurahan, 0, ',', '.') }}
                        </div>

                        <div class="summary-caption">
                            Kelurahan terdaftar
                        </div>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon green">
                        <i class="bi bi-shop"></i>
                    </div>

                    <div>
                        <div class="summary-label">
                            Total UMKM Terdaftar
                        </div>

                        <div class="summary-value">
                            {{ number_format($totalUmkm, 0, ',', '.') }}
                        </div>

                        <div class="summary-caption">
                            Seluruh UMKM di Kecamatan Walantaka
                        </div>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon orange">
                        <i class="bi bi-bullseye"></i>
                    </div>

                    <div>
                        <div class="summary-label">
                            Pencapaian Target Keseluruhan
                        </div>

                        <div class="summary-value">
                            {{ number_format($persentaseKeseluruhan, 1, ',', '.') }}%
                        </div>

                        <div class="summary-caption">
                            Target: {{ number_format($totalTarget, 0, ',', '.') }} UMKM
                        </div>
                    </div>
                </div>

            </section>

            <!-- PANEL TABEL -->
            <section class="table-panel">

                <div class="panel-heading">
                    <h5 class="panel-title">
                        Data Monitoring Kelurahan
                    </h5>

                    <p class="panel-subtitle">
                        Daftar jumlah UMKM dan pencapaian target setiap kelurahan.
                    </p>
                </div>

                <!-- PENCARIAN -->
                <div class="search-data">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="cariKelurahan"
                        placeholder="Cari nama kelurahan..."
                    >
                </div>

                <!-- JUMLAH DATA -->
                <div class="table-info-row">

                    <div class="per-page">
                        Menampilkan maksimal 10 kelurahan per halaman
                    </div>

                    <div class="pagination-info">
                        Menampilkan {{ $kelurahan->firstItem() ?? 0 }}
                        - {{ $kelurahan->lastItem() ?? 0 }}
                        dari {{ $kelurahan->total() }} kelurahan
                    </div>

                </div>

                <!-- TABEL -->
                <div class="table-responsive">

                    <table class="monitoring-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelurahan</th>
                                <th>Target UMKM</th>
                                <th>UMKM Terdaftar</th>
                                <th>Progres Pencapaian</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody id="tabelKelurahan">

                            @forelse($kelurahan as $index => $item)

                                @php
                                    $target = (int) $item->target_umkm;
                                    $jumlahUmkm = (int) $item->umkm_count;

                                    $persentase = $target > 0
                                        ? round(($jumlahUmkm / $target) * 100, 1)
                                        : 0;

                                    $lebarProgress = min($persentase, 100);
                                @endphp

                                <tr class="baris-kelurahan">

                                    <td class="number-cell">
                                        {{ $kelurahan->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <div class="kelurahan-name">
                                            {{ $item->nama_kelurahan }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="target-number">
                                            {{ number_format($target, 0, ',', '.') }}
                                        </span>
                                        UMKM
                                    </td>

                                    <td>
                                        <strong>
                                            {{ number_format($jumlahUmkm, 0, ',', '.') }}
                                        </strong>
                                        UMKM
                                    </td>

                                    <td>
                                        <div class="progress-wrapper">

                                            <div class="progress-info">
                                                <span>
                                                    {{ $jumlahUmkm }} / {{ $target }}
                                                </span>

                                                <span class="progress-percent">
                                                    {{ number_format($persentase, 1, ',', '.') }}%
                                                </span>
                                            </div>

                                            <div class="progress">
                                                <div
                                                    class="progress-bar {{ $target > 0 && $jumlahUmkm >= $target ? 'complete' : '' }}"
                                                    role="progressbar"
                                                    style="width: {{ $lebarProgress }}%"
                                                    aria-valuenow="{{ $lebarProgress }}"
                                                    aria-valuemin="0"
                                                    aria-valuemax="100"
                                                ></div>
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        @if($target > 0 && $jumlahUmkm >= $target)
                                            <span class="status-badge status-complete">
                                                <i class="bi bi-check-circle-fill"></i>
                                                Target Tercapai
                                            </span>
                                        @else
                                            <span class="status-badge status-empty">
                                                <i class="bi bi-exclamation-circle-fill"></i>
                                                Belum Tercapai
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-row">
                                        <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                        Belum ada data kelurahan.
                                    </td>
                                </tr>

                            @endforelse

                            <tr id="hasilPencarianKosong" style="display:none;">
                                <td colspan="6" class="empty-row">
                                    <i class="bi bi-search fs-4 d-block mb-2"></i>
                                    Kelurahan yang dicari tidak ditemukan.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="pagination-wrapper">
                    {{ $kelurahan->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>

            </section>

        </main>

    </div>

</div>

<!-- MODAL KONFIRMASI LOGOUT -->
<div
    class="modal fade"
    id="modalLogout"
    tabindex="-1"
    aria-labelledby="modalLogoutLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalLogoutLabel">
                    Konfirmasi Logout
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup"
                ></button>
            </div>

            <div class="modal-body text-center py-4">
                <i
                    class="bi bi-box-arrow-right text-danger"
                    style="font-size: 45px;"
                ></i>

                <p class="mt-3 mb-1 fw-semibold">
                    Apakah kamu yakin ingin keluar?
                </p>

                <small class="text-muted">
                    Kamu harus login kembali untuk menggunakan aplikasi SIP-UMKM.
                </small>
            </div>

            <div class="modal-footer justify-content-center">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Batal
                </button>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        Ya, Logout
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Pencarian nama kelurahan pada data halaman yang sedang tampil.
    const inputCari = document.getElementById('cariKelurahan');
    const barisKelurahan = document.querySelectorAll('.baris-kelurahan');
    const hasilKosong = document.getElementById('hasilPencarianKosong');

    inputCari.addEventListener('input', function () {

        const kataKunci = this.value.toLowerCase().trim();
        let jumlahTerlihat = 0;

        barisKelurahan.forEach(function (baris) {

            const namaKelurahan = baris
                .querySelector('.kelurahan-name')
                .textContent
                .toLowerCase();

            const cocok = namaKelurahan.includes(kataKunci);

            baris.style.display = cocok ? '' : 'none';

            if (cocok) {
                jumlahTerlihat++;
            }
        });

        hasilKosong.style.display =
            jumlahTerlihat === 0 ? '' : 'none';
    });

    // SIDEBAR RESPONSIVE: BUKA DAN TUTUP MENU MOBILE
    document.addEventListener('DOMContentLoaded', function () {

        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuLinks = document.querySelectorAll('.sidebar .menu-link');

        if (!sidebar || !sidebarToggle || !sidebarClose || !sidebarOverlay) {
            return;
        }

        function bukaSidebar() {
            sidebar.classList.add('open');
            sidebarOverlay.classList.add('show');

            sidebarToggle.setAttribute('aria-expanded', 'true');

            document.body.style.overflow = 'hidden';
        }

        function tutupSidebar() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.remove('show');

            sidebarToggle.setAttribute('aria-expanded', 'false');

            document.body.style.overflow = '';
        }

        sidebarToggle.addEventListener('click', function () {
            if (sidebar.classList.contains('open')) {
                tutupSidebar();
            } else {
                bukaSidebar();
            }
        });

        sidebarClose.addEventListener('click', tutupSidebar);

        sidebarOverlay.addEventListener('click', tutupSidebar);

        menuLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 700) {
                    tutupSidebar();
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                tutupSidebar();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 700) {
                tutupSidebar();
            }
        });

    });
</script>

</body>
</html>