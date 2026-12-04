<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIP-UMKM</title>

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
            overflow-x: hidden;
            z-index: 1100;
            flex-shrink: 0;
            transition: transform .3s ease;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.25);
            border-radius: 10px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 3px;
        }

        .brand-logo-fallback {
            width: 44px;
            height: 44px;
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
            border: none;
            background: transparent;
            color: white;
            font-size: 23px;
            cursor: pointer;
            padding: 3px 6px;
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
            background: rgba(8, 25, 48, .55);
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
            overflow: visible;
            min-width: 0;
        }

        /* HEADER TETAP */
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
            width: 38px;
            height: 38px;
            border: 1px solid #DFE7F1;
            background: white;
            color: #17385F;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
        }

        .sidebar-toggle:hover {
            background: #EAF2FF;
        }

        .topbar-brand {
            font-size: 14px;
            font-weight: 700;
            color: #17385F;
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
        }

        .logout-btn:hover {
            background: #FFF1F1;
            color: #D33;
        }

        /* AREA KONTEN */
        .main-content {
            flex: 1 0 auto;
            min-height: auto;
            margin-top: 60px;
            padding: 24px;
            overflow: visible;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        .page-heading {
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
        }

        /* KARTU STATISTIK */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border: 1px solid #DFE7F1;
            border-radius: 8px;
            padding: 18px;
            min-height: 116px;
        }

        .stat-title {
            font-size: 12px;
            color: #8194AC;
            margin-bottom: 12px;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: #17385F;
            line-height: 1.2;
        }

        .stat-subtitle {
            font-size: 11px;
            color: #9AAABD;
            margin-top: 7px;
        }

        .stat-value.currency {
            font-size: 20px;
        }

        /* GRAFIK DAN MONITORING */
        .overview-grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 16px;
            margin-bottom: 22px;
            align-items: stretch;
        }

        .panel {
            background: white;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
            padding: 20px;
            min-width: 0;
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            color: #17385F;
            margin-bottom: 5px;
        }

        .panel-description {
            font-size: 11px;
            color: #91A1B5;
            margin-bottom: 22px;
        }

        .chart-row {
            display: grid;
            grid-template-columns: 105px 1fr 35px;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .chart-label {
            font-size: 11px;
            color: #617A98;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .chart-track {
            height: 8px;
            background: #EDF2F8;
            border-radius: 10px;
            overflow: hidden;
        }

        .chart-fill {
            height: 100%;
            background: #2864FF;
            border-radius: 10px;
        }

        .chart-number {
            font-size: 10px;
            color: #71869F;
            text-align: right;
        }

        /* MONITORING */
        .monitoring-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
            margin-bottom: 17px;
        }

        .monitoring-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid #EEF2F7;
        }

        .monitoring-name {
            font-size: 12px;
            font-weight: 600;
            color: #47617F;
        }

        .status-pill {
            border-radius: 20px;
            padding: 5px 10px;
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

        .monitoring-note {
            background: #EAF2FF;
            border-radius: 7px;
            padding: 12px;
            font-size: 11px;
            line-height: 1.6;
            color: #41648F;
            margin-bottom: 14px;
        }

        .monitoring-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            background: #2864C7;
            color: white;
            border-radius: 6px;
            font-size: 11px;
            text-decoration: none;
        }

        .monitoring-button:hover {
            background: #174EAA;
            color: white;
        }

        /* TABEL */
        .table-panel {
            background: white;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .table-heading h5 {
            font-size: 16px;
            font-weight: 700;
            color: #17385F;
            margin: 0;
        }

        .table-heading span {
            font-size: 11px;
            color: #91A1B5;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .dashboard-table thead {
            background: #EAF2FF;
        }

        .dashboard-table th {
            color: #41648F;
            font-size: 11px;
            font-weight: 700;
            padding: 13px 12px;
            text-align: left;
        }

        .dashboard-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #EDF1F6;
            font-size: 11px;
            color: #607791;
        }

        .dashboard-table tbody tr:last-child td {
            border-bottom: none;
        }

        .empty-state {
            text-align: center;
            padding: 30px !important;
            color: #91A1B5 !important;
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

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .overview-grid {
                grid-template-columns: 1fr;
            }
        }

        /* RESPONSIVE HP */
        @media (max-width: 700px) {
            .sidebar {
                top: 0;
                left: 0;
                width: 270px;
                max-width: 85%;
                height: 100vh;
                padding: 20px 18px;
                flex-direction: column;
                align-items: stretch;
                justify-content: flex-start;
                gap: 24px;
                overflow-x: hidden;
                overflow-y: auto;
                white-space: normal;
                transform: translateX(-105%);
                visibility: hidden;
                transition: transform .3s ease, visibility .3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
                visibility: visible;
            }

            .brand {
                display: flex;
                align-items: center;
                width: 100%;
            }

            .sidebar-close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar-close:hover {
                color: #C6D7F0;
            }

            .sidebar-bottom {
                display: block;
            }

            .menu-group {
                flex: initial;
                flex-direction: column;
                align-items: stretch;
                gap: 7px;
            }

            .menu-label {
                display: block;
            }

            .menu-link {
                width: 100%;
                min-width: 0;
                height: 43px;
                justify-content: flex-start;
                padding: 0 12px;
                gap: 12px;
                font-size: 12px;
            }

            .menu-link i {
                font-size: 17px;
            }

            .menu-link span {
                display: inline;
            }

            .main-area {
                width: 100%;
                min-height: 100vh;
                height: auto;
                margin-left: 0;
                margin-top: 0;
                overflow: visible;
            }

            /* HEADER HP TETAP DI ATAS */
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
                gap: 10px;
            }

            .topbar-left {
                display: flex;
            }

            .topbar-right {
                gap: 10px;
            }

            .topbar-user > div:last-child {
                display: none;
            }

            .logout-btn {
                padding: 7px 10px;
                font-size: 11px;
            }

            /* KONTEN HP TIDAK TERTUTUP HEADER */
            .main-content {
                flex: 1 0 auto;
                min-height: auto;
                margin-top: 54px;
                padding: 16px 12px;
                overflow: visible;
                overflow-x: hidden;
            }

            .page-heading {
                margin-bottom: 16px;
            }

            .page-title {
                font-size: 21px;
            }

            .page-description {
                font-size: 12px;
                line-height: 1.5;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                margin-bottom: 16px;
            }

            .stat-card {
                min-height: 100px;
                padding: 13px;
            }

            .stat-title {
                font-size: 11px;
                margin-bottom: 8px;
            }

            .stat-value {
                font-size: 21px;
                overflow-wrap: anywhere;
            }

            .stat-value.currency {
                font-size: 17px;
            }

            .stat-subtitle {
                font-size: 10px;
                line-height: 1.4;
            }

            .overview-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
                margin-bottom: 16px;
            }

            .panel,
            .table-panel {
                padding: 15px 12px;
            }

            .panel-title,
            .table-heading h5 {
                font-size: 14px;
            }

            .panel-description {
                font-size: 10px;
                margin-bottom: 16px;
            }

            .chart-row {
                grid-template-columns: minmax(75px, 95px) minmax(0, 1fr) 30px;
                gap: 7px;
            }

            .chart-label {
                font-size: 10px;
            }

            .monitoring-name {
                font-size: 11px;
            }

            .status-pill {
                padding: 4px 8px;
                font-size: 9px;
            }

            .monitoring-note {
                font-size: 10px;
            }

            .monitoring-button {
                font-size: 10px;
                padding: 8px 11px;
            }

            .table-heading {
                align-items: flex-start;
                gap: 8px;
                flex-wrap: wrap;
            }

            .table-heading span {
                font-size: 10px;
            }

            .dashboard-table {
                min-width: 560px;
            }
        }

        /* HP SANGAT KECIL */
        @media (max-width: 420px) {
            .main-content {
                padding: 13px 9px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                min-height: 88px;
            }

            .chart-row {
                grid-template-columns: minmax(65px, 82px) minmax(0, 1fr) 28px;
                gap: 6px;
            }
        }

        /* HP LANDSCAPE */
        @media (max-width: 700px) and (orientation: landscape) and (max-height: 500px) {
            .sidebar {
                padding-top: 12px;
                padding-bottom: 12px;
            }

            .topbar {
                height: 48px;
                min-height: 48px;
            }

            .main-content {
                margin-top: 48px;
                padding-top: 12px;
                padding-bottom: 12px;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebarMenu">

        <div class="brand">
            @if(file_exists(public_path('images/logo-walantaka.png')))
                <img src="{{ asset('images/logo-walantaka.png') }}" class="brand-logo" alt="Logo Kecamatan Walantaka">
            @else
                <div class="brand-logo-fallback">
                    <i class="bi bi-building"></i>
                </div>
            @endif

            <div>
                <div class="brand-name">SIP-UMKM</div>
                <div class="brand-caption">Kecamatan Walantaka</div>
            </div>

            <button type="button"
                    class="sidebar-close"
                    id="sidebarClose"
                    aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="menu-group">
            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}" class="menu-link active">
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

    <!-- OVERLAY SIDEBAR -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- AREA UTAMA -->
    <div class="main-area">

        <!-- HEADER -->
        <header class="topbar">

            <div class="topbar-left">

                <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Buka menu"
                        aria-expanded="false">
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

                <button type="button"
                        class="logout-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#modalLogout">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </button>

            </div>

        </header>

        <!-- KONTEN DASHBOARD -->
        <main class="main-content">

            <div class="page-heading">
                <h1 class="page-title">Dashboard</h1>
            </div>

            <!-- KARTU STATISTIK -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-title">Total UMKM</div>
                    <div class="stat-value">{{ number_format($totalUmkm, 0, ',', '.') }}</div>
                    <div class="stat-subtitle">Jumlah seluruh UMKM terdaftar</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Kelurahan</div>
                    <div class="stat-value">{{ number_format($totalKelurahan, 0, ',', '.') }}</div>
                    <div class="stat-subtitle">Wilayah terdata</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Total Target</div>
                    <div class="stat-value">
                        {{ number_format($totalTarget, 0, ',', '.') }}
                    </div>
                    <div class="stat-subtitle">Jumlah target kelurahan</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">Target Tercapai</div>
                    <div class="stat-value">
                        {{ $kelurahanTercapai }} / {{ $totalKelurahan }}
                    </div>
                    <div class="stat-subtitle">
                        {{ $kelurahanBelumTercapai }} kelurahan belum tercapai
                    </div>
                </div>

            </div>

            <!-- GRAFIK DAN MONITORING -->
            <div class="overview-grid">

                <section class="panel">

                    <h5 class="panel-title">Sebaran UMKM per Kelurahan</h5>
                    <p class="panel-description">
                        Jumlah UMKM yang terdaftar pada setiap kelurahan.
                    </p>

                    @forelse($kelurahan as $item)
                        @php
                            $maksimum = max(1, $kelurahan->max('umkm_count'));
                            $persen = ($item->umkm_count / $maksimum) * 100;
                        @endphp

                        <div class="chart-row">
                            <div class="chart-label" title="{{ $item->nama_kelurahan }}">
                                {{ $item->nama_kelurahan }}
                            </div>

                            <div class="chart-track">
                                <div class="chart-fill" style="width: {{ $persen }}%"></div>
                            </div>

                            <div class="chart-number">
                                {{ $item->umkm_count }}
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            Belum ada data kelurahan.
                        </div>
                    @endforelse

                </section>

                <section class="panel">

                    <h5 class="panel-title">Monitoring Target UMKM</h5>
                    <p class="panel-description">
                        Pemantauan pencapaian target UMKM setiap kelurahan.
                    </p>

                    <div class="monitoring-list">

                        <div class="monitoring-item">
                            <span class="monitoring-name">Target Tercapai</span>
                            <span class="status-pill status-success">
                                {{ $kelurahanTercapai }} Kelurahan
                            </span>
                        </div>

                        <div class="monitoring-item">
                            <span class="monitoring-name">Belum Tercapai</span>
                            <span class="status-pill status-warning">
                                {{ $kelurahanBelumTercapai }} Kelurahan
                            </span>
                        </div>

                        <div class="monitoring-item">
                            <span class="monitoring-name">Persentase Target</span>
                            <strong style="font-size:13px;color:#2864C7">
                                {{ $persentaseTarget }}%
                            </strong>
                        </div>

                    </div>

                    <div class="monitoring-note">
                        <i class="bi bi-info-circle"></i>
                        Total UMKM terdaftar sebanyak
                        <strong>{{ number_format($totalUmkm, 0, ',', '.') }}</strong>
                        dari target
                        <strong>{{ number_format($totalTarget, 0, ',', '.') }}</strong>
                        UMKM.
                    </div>

                    <a href="#data-umkm" class="monitoring-button">
                        Lihat Data UMKM
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                </section>

            </div>

            <!-- TABEL UMKM TERBARU -->
            <section class="table-panel" id="data-umkm">

                <div class="table-heading">
                    <h5>Data UMKM Terbaru</h5>
                    <span>2 data terbaru</span>
                </div>

                <div class="table-responsive">
                    <table class="dashboard-table" id="tableUmkm">

                        <thead>
                            <tr>
                                <th>Nama Usaha</th>
                                <th>Nama Pemilik</th>
                                <th>Kelurahan</th>
                                <th>Omzet</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($umkmTerbaru as $item)
                                @php
                                    $dataKelurahan = $kelurahan->firstWhere(
                                        'id_kelurahan',
                                        $item->kelurahan_id
                                    );

                                    $tercapai = $dataKelurahan
                                        && $dataKelurahan->target_umkm > 0
                                        && $dataKelurahan->umkm_count >= $dataKelurahan->target_umkm;
                                @endphp

                                <tr>
                                    <td>{{ $item->nama_usaha }}</td>
                                    <td>{{ $item->nama_pemilik }}</td>
                                    <td>{{ $item->kelurahan->nama_kelurahan ?? '-' }}</td>
                                    <td>
                                        Rp {{ number_format($item->omzet ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($tercapai)
                                            <span class="status-pill status-success">
                                                Target tercapai
                                            </span>
                                        @else
                                            <span class="status-pill status-warning">
                                                Terdaftar
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        Belum ada data UMKM yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

            </section>

        </main>

    </div>

</div>

<!-- MODAL LOGOUT -->
<div class="modal fade" id="modalLogout" tabindex="-1"
     aria-labelledby="modalLogoutLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalLogoutLabel">
                    Konfirmasi Logout
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup">
                </button>
            </div>

            <div class="modal-body text-center py-4">

                <i class="bi bi-box-arrow-right text-danger"
                   style="font-size: 45px;">
                </i>

                <p class="mt-3 mb-1 fw-semibold">
                    Apakah kamu yakin ingin keluar?
                </p>

                <small class="text-muted">
                    Kamu harus login kembali untuk menggunakan aplikasi SIP-UMKM.
                </small>

            </div>

            <div class="modal-footer justify-content-center">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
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

<!-- JAVASCRIPT SIDEBAR -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebarMenu');
        const toggleButton = document.getElementById('sidebarToggle');
        const closeButton = document.getElementById('sidebarClose');
        const overlay = document.getElementById('sidebarOverlay');
        const menuLinks = document.querySelectorAll('.sidebar .menu-link');

        function bukaSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('show');
            toggleButton.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function tutupSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            toggleButton.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        toggleButton.addEventListener('click', function () {
            if (sidebar.classList.contains('open')) {
                tutupSidebar();
            } else {
                bukaSidebar();
            }
        });

        closeButton.addEventListener('click', tutupSidebar);
        overlay.addEventListener('click', tutupSidebar);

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