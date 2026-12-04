<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $formatLaporan->judul_laporan ?? 'Laporan Rekapitulasi SIP-UMKM' }}</title>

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
            color: #19324F;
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

        .brand-logo-fallback {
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
        }

        .topbar-user-role {
            font-size: 10px;
            color: #8194AC;
        }

        .logout-btn {
            border: 1px solid #DFE7F1;
            background: white;
            color: #526B88;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 11px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .logout-btn:hover {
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #17385F;
            margin-bottom: 5px;
        }

        .page-description {
            font-size: 13px;
            color: #8294AA;
            margin: 0;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            background: #1054B9;
            color: white;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .primary-btn:hover {
            background: #0B4297;
            color: white;
        }

        /* KARTU STATISTIK */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border: 1px solid #DFE7F1;
            border-radius: 9px;
            padding: 18px 20px;
            min-height: 105px;
        }

        .stat-title {
            font-size: 12px;
            color: #8194AC;
            margin-bottom: 11px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            color: #17385F;
            line-height: 1.2;
        }

        .stat-subtitle {
            font-size: 10px;
            color: #9AAABD;
            margin-top: 6px;
        }

        /* PANEL LAPORAN */
        .report-panel {
            background: white;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .filter-section {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 20px;
            border-bottom: 1px solid #EDF1F6;
            margin-bottom: 22px;
        }

        .filter-field {
            width: 260px;
            max-width: 100%;
        }

        .filter-field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #526B88;
            margin-bottom: 7px;
        }

        .filter-field select {
            width: 100%;
            height: 38px;
            padding: 0 10px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            outline: none;
            color: #526B88;
            font-size: 11px;
            background: white;
        }

        .filter-btn {
            height: 38px;
            padding: 0 16px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }

        .filter-apply {
            border: none;
            background: #1054B9;
            color: white;
        }

        .filter-apply:hover {
            background: #0B4297;
        }

        .filter-reset {
            border: 1px solid #DFE7F1;
            background: white;
            color: #526B88;
        }

        .filter-reset:hover {
            background: #F5F8FC;
        }

        /* IDENTITAS LAPORAN */
        .report-header {
            text-align: center;
            margin-bottom: 22px;
        }

        .report-header h2 {
            font-size: 17px;
            font-weight: 800;
            color: #17385F;
            margin-bottom: 5px;
        }

        .report-header h3 {
            font-size: 14px;
            font-weight: 700;
            color: #17385F;
            margin-bottom: 6px;
        }

        .report-header p {
            font-size: 11px;
            color: #8194AC;
            margin-bottom: 3px;
        }

        .report-line {
            height: 2px;
            background: #17385F;
            margin: 15px 0 20px;
        }

        .table-title {
            font-size: 13px;
            font-weight: 700;
            color: #17385F;
            margin-bottom: 12px;
        }

        /* TABEL */
        .table-responsive {
            overflow-x: auto;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .report-table thead {
            background: #EAF2FF;
        }

        .report-table th {
            color: #41648F;
            font-size: 11px;
            font-weight: 700;
            padding: 13px 12px;
            text-align: left;
            border: 1px solid #DFE7F1;
        }

        .report-table td {
            padding: 13px 12px;
            border: 1px solid #E5ECF5;
            font-size: 11px;
            color: #607791;
        }

        .report-table tbody tr:nth-child(even) {
            background: #FAFCFF;
        }

        .text-center {
            text-align: center !important;
        }

        .status-pill {
            display: inline-block;
            border-radius: 20px;
            padding: 5px 9px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-success {
            background: #E7F8EF;
            color: #21945A;
        }

        .status-warning {
            background: #FFF4DF;
            color: #C28A25;
        }

        .empty-state {
            text-align: center;
            padding: 25px !important;
            color: #91A1B5 !important;
        }

        /* TOTAL TABEL */
        .report-table tfoot td {
            background: #F3F7FD;
            font-weight: 700;
            color: #17385F;
        }

        /* TANDA TANGAN */
        .signature-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 35px;
        }

        .signature-box {
            width: 230px;
            text-align: center;
            color: #526B88;
            font-size: 11px;
            line-height: 1.7;
        }

        .signature-space {
            height: 65px;
        }

        .signature-name {
            font-weight: 700;
            color: #17385F;
            text-decoration: underline;
        }

        .report-note {
            margin-top: 25px;
            padding: 12px 14px;
            background: #EAF2FF;
            border-radius: 7px;
            color: #41648F;
            font-size: 10px;
            line-height: 1.7;
        }

        .report-footer {
            margin-top: 18px;
            text-align: center;
            font-size: 10px;
            color: #91A1B5;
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

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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
                padding: 16px 12px;
                overflow: visible;
                min-height: auto;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 21px;
            }

            .report-panel {
                padding: 15px;
            }
        }

        /* CETAK / SIMPAN PDF */
        @media print {
            @page {
                size: A4 landscape;
                margin: 15mm;
            }

            html, body {
                background: white !important;
                overflow: visible !important;
            }

            .sidebar,
            .sidebar-overlay,
            .topbar,
            .no-print,
            .stats-grid {
                display: none !important;
            }

            .main-area {
                width: 100% !important;
                margin: 0 !important;
                min-height: auto !important;
            }

            .main-content {
                margin-top: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
            }

            .report-panel {
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .filter-section {
                display: none !important;
            }

            .report-table {
                min-width: 0 !important;
            }

            .report-table th,
            .report-table td {
                font-size: 10px;
                padding: 8px;
            }

            .report-note {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .status-pill,
            .report-table thead {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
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
                <img src="{{ asset('images/logo-walantaka.png') }}"
                     class="brand-logo"
                     alt="Logo Kecamatan Walantaka">
            @else
                <div class="brand-logo-fallback">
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

            <a href="{{ route('data-kelurahan.index') }}" class="menu-link">
                <i class="bi bi-buildings"></i>
                <span>Monitoring Kelurahan</span>
            </a>

            <a href="{{ route('laporan.index') }}" class="menu-link active">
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
        <header class="topbar no-print">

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

                <!-- TOMBOL LOGOUT -->
                <button
                    type="button"
                    class="logout-btn"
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

            <!-- JUDUL HALAMAN -->
            <div class="page-heading">

                <div>
                    <h1 class="page-title">Laporan Rekapitulasi</h1>
                </div>

                <a href="{{ route('laporan.download-pdf', request()->only('kelurahan_id')) }}"
                    class="primary-btn no-print">
                        <i class="bi bi-file-earmark-pdf"></i>
                        Unduh PDF
                </a>

            </div>

            <!-- KARTU STATISTIK -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-title">Total UMKM Terdaftar</div>
                    <div class="stat-value">
                        {{ number_format($totalUmkm, 0, ',', '.') }}
                    </div>
                    <div class="stat-subtitle">
                        Seluruh UMKM yang tercatat dalam sistem
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Kelurahan</div>
                    <div class="stat-value">
                        {{ number_format($totalKelurahan, 0, ',', '.') }}
                    </div>
                    <div class="stat-subtitle">
                        Kelurahan di Kecamatan Walantaka
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Persentase Pencapaian Target</div>
                    <div class="stat-value">
                        {{ number_format($persentaseTarget, 1, ',', '.') }}%
                    </div>
                    <div class="stat-subtitle">
                        Dari total target {{ number_format($totalTarget, 0, ',', '.') }} UMKM
                    </div>
                </div>

            </div>

            <!-- PANEL LAPORAN -->
            <section class="report-panel">

                <!-- FILTER -->
                <form action="{{ route('laporan.index') }}"
                      method="GET"
                      class="filter-section no-print">

                    <div class="filter-field">
                        <label for="kelurahan_id">Filter Kelurahan</label>

                        <select name="kelurahan_id" id="kelurahan_id">
                            <option value="">Semua Kelurahan</option>

                            @foreach($daftarKelurahan as $item)
                                <option value="{{ $item->id_kelurahan }}"
                                    {{ request('kelurahan_id') == $item->id_kelurahan ? 'selected' : '' }}>
                                    {{ $item->nama_kelurahan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="filter-btn filter-apply">
                        <i class="bi bi-funnel"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('laporan.index') }}" class="filter-btn filter-reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>

                </form>

                <!-- IDENTITAS LAPORAN -->
                <div class="report-header">

                    <h2>{{ $formatLaporan->nama_instansi ?? 'PEMERINTAH KOTA SERANG' }}</h2>
                    <h3>{{ $formatLaporan->judul_laporan ?? 'KECAMATAN WALANTAKA' }}</h3>

                    @if($formatLaporan && $formatLaporan->alamat_instansi)
                        <p>{{ $formatLaporan->alamat_instansi }}</p>
                    @endif

                    <p>Laporan Rekapitulasi Data UMKM</p>
                    <p>Periode: Sampai dengan {{ now()->format('d/m/Y') }}</p>

                </div>

                <div class="report-line"></div>

                <div class="table-title">
                    Rekapitulasi UMKM Berdasarkan Kelurahan
                </div>

                <!-- TABEL REKAPITULASI -->
                <div class="table-responsive">

                    <table class="report-table">

                        <thead>
                            <tr>
                                <th class="text-center" style="width:60px">No</th>
                                <th>Nama Kelurahan</th>

                                @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                                    <th class="text-center">Target UMKM</th>
                                @endif

                                <th class="text-center">Jumlah UMKM</th>

                                @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                                    <th class="text-center">Persentase</th>
                                    <th class="text-center">Status</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($kelurahan as $index => $item)

                                @php
                                    $target = $item->target_umkm ?? 0;

                                    $persentase = $target > 0
                                        ? round(($item->umkm_count / $target) * 100, 1)
                                        : 0;

                                    $tercapai = $target > 0
                                        && $item->umkm_count >= $target;
                                @endphp

                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td>
                                        {{ $item->nama_kelurahan }}
                                    </td>

                                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                                        <td class="text-center">
                                            {{ number_format($target, 0, ',', '.') }}
                                        </td>
                                    @endif

                                    <td class="text-center">
                                        {{ number_format($item->umkm_count, 0, ',', '.') }}
                                    </td>

                                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                                        <td class="text-center">
                                            {{ number_format($persentase, 1, ',', '.') }}%
                                        </td>

                                        <td class="text-center">
                                            @if($tercapai)
                                                <span class="status-pill status-success">
                                                    Tercapai
                                                </span>
                                            @else
                                                <span class="status-pill status-warning">
                                                    Belum Tercapai
                                                </span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="{{ (!$formatLaporan || $formatLaporan->tampilkan_target) ? 6 : 3 }}" class="empty-state">
                                        Belum ada data kelurahan untuk ditampilkan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        @if($kelurahan->count() > 0)
                            <tfoot>
                                <tr>
                                    <td colspan="2">TOTAL</td>

                                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                                        <td class="text-center">
                                            {{ number_format($kelurahan->sum('target_umkm'), 0, ',', '.') }}
                                        </td>
                                    @endif

                                    <td class="text-center">
                                        {{ number_format($kelurahan->sum('umkm_count'), 0, ',', '.') }}
                                    </td>

                                    @if(!$formatLaporan || $formatLaporan->tampilkan_target)
                                        <td class="text-center">
                                            {{ number_format(
                                                $kelurahan->sum('target_umkm') > 0
                                                    ? ($kelurahan->sum('umkm_count') / $kelurahan->sum('target_umkm')) * 100
                                                    : 0,
                                                1,
                                                ',',
                                                '.'
                                            ) }}%
                                        </td>

                                        <td class="text-center">-</td>
                                    @endif
                                </tr>
                            </tfoot>
                        @endif

                    </table>

                </div>

                <!-- TANDA TANGAN -->
                <div class="signature-section">

                    <div class="signature-box">

                        <p>Walantaka, {{ now()->format('d/m/Y') }}</p>
                        <p>Mengetahui,</p>
                        <p>{{ $formatLaporan->penandatangan ?? 'Camat Walantaka' }}</p>

                        <div class="signature-space"></div>

                        <div class="signature-name">
                            ........................................
                        </div>

                        <p>NIP. ....................................</p>

                    </div>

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

<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SIDEBAR RESPONSIVE -->
<script>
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