<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - SIP-UMKM</title>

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
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255,255,255,.15);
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
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            margin-left: auto;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: white;
            font-size: 18px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .sidebar-close:hover {
            background: rgba(255,255,255,.12);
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
            min-height: 43px;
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
            border: none;
            border-radius: 7px;
            background: transparent;
            color: #19324F;
            font-size: 23px;
            cursor: pointer;
        }

        .sidebar-toggle:hover {
            background: #F1F6FE;
        }

        .topbar-brand {
            font-size: 14px;
            font-weight: 700;
            color: #19324F;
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
            margin-top: 60px;
            padding: 26px 24px;
            min-height: auto;
            overflow: visible;
        }

        .page-heading {
            margin-bottom: 23px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #17385F;
            margin-bottom: 6px;
        }

        .page-description {
            font-size: 13px;
            color: #8294AA;
            margin: 0;
        }

        .alert {
            font-size: 12px;
            border-radius: 7px;
        }

        /* TAB */
        .settings-tabs {
            display: flex;
            align-items: center;
            gap: 25px;
            border-bottom: 1px solid #DFE7F1;
            margin-bottom: 22px;
        }

        .settings-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0 2px 13px;
            margin-bottom: -1px;
            border: none;
            border-bottom: 2px solid transparent;
            background: transparent;
            color: #8194AC;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .settings-tab i {
            font-size: 15px;
        }

        .settings-tab:hover {
            color: #1054B9;
        }

        .settings-tab.active {
            color: #1054B9;
            border-bottom-color: #1054B9;
        }

        /* PANEL */
        .settings-panel {
            background: white;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
            padding: 22px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .panel-title {
            color: #17385F;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .panel-description {
            color: #91A1B5;
            font-size: 11px;
            margin: 0;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            background: #1054B9;
            color: white;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
        }

        .primary-btn:hover {
            background: #0B4297;
            color: white;
        }

        /* PENCARIAN */
        .table-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .table-count {
            color: #8194AC;
            font-size: 11px;
        }

        .table-search {
            width: 230px;
            height: 34px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 10px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            color: #91A1B5;
        }

        .table-search input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 11px;
            color: #526B88;
        }

        /* TABEL */
        .table-responsive {
            overflow-x: auto;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .user-table thead {
            background: #EAF2FF;
        }

        .user-table th {
            color: #41648F;
            font-size: 11px;
            font-weight: 700;
            padding: 13px 12px;
            text-align: left;
            border: 1px solid #DFE7F1;
            white-space: nowrap;
        }

        .user-table td {
            padding: 13px 12px;
            border: 1px solid #E5ECF5;
            font-size: 11px;
            color: #607791;
            vertical-align: middle;
        }

        .user-table tbody tr:nth-child(even) {
            background: #FAFCFF;
        }

        .user-table tbody tr:hover {
            background: #F3F7FD;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 150px;
        }

        .table-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #EAF2FF;
            color: #2864C7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .table-user-name {
            font-size: 11px;
            font-weight: 700;
            color: #29496D;
        }

        .table-user-email {
            font-size: 10px;
            color: #91A1B5;
            margin-top: 3px;
        }

        .role-pill {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #EDF3FF;
            color: #3568B2;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pill {
            display: inline-block;
            border-radius: 20px;
            padding: 5px 9px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-active {
            background: #E7F8EF;
            color: #21945A;
        }

        .status-inactive {
            background: #FFF0F0;
            color: #D34B4B;
        }

        /* TOMBOL AKSI */
        .action-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
            min-width: 190px;
        }

        .action-group form {
            display: inline-flex;
            margin: 0;
        }

        .action-btn {
            min-height: 32px;
            padding: 0 10px;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 1px solid #DFE7F1;
            background: white;
            color: #52749B;
            font-size: 11px;
            cursor: pointer;
            white-space: nowrap;
        }

        .action-btn:hover {
            background: #EDF4FF;
            color: #1054B9;
        }

        .action-btn.action-disable {
            color: #D18B35;
            border-color: #F0D8B4;
        }

        .action-btn.action-disable:hover {
            background: #FFF6E8;
            color: #B8781D;
        }

        .action-btn.action-enable {
            color: #21945A;
            border-color: #BFE8D0;
        }

        .action-btn.action-enable:hover {
            background: #E7F8EF;
            color: #16804A;
        }

        .empty-state {
            text-align: center;
            padding: 28px !important;
            color: #91A1B5 !important;
        }

        .table-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 18px;
            padding: 12px 14px;
            background: #F0F6FF;
            border: 1px solid #E0EBFA;
            border-radius: 7px;
            color: #55769E;
            font-size: 10px;
            line-height: 1.7;
        }

        .table-note i {
            font-size: 14px;
            margin-top: 1px;
        }

        /* FORM */
        .form-label {
            color: #526B88;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            min-height: 39px;
            border-color: #DFE7F1;
            border-radius: 6px;
            color: #526B88;
            font-size: 11px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #7CA9E8;
            box-shadow: 0 0 0 3px rgba(16,84,185,.08);
        }

        .form-text {
            color: #91A1B5;
            font-size: 10px;
        }

        /* MODAL */
        .modal-content {
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid #EAF0F7;
        }

        .modal-title {
            color: #17385F;
            font-size: 15px;
            font-weight: 700;
        }

        .modal-body {
            padding: 22px;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid #EAF0F7;
        }

        .secondary-btn {
            padding: 9px 14px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            background: white;
            color: #526B88;
            font-size: 11px;
            font-weight: 600;
        }

        .secondary-btn:hover {
            background: #F5F8FC;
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

            .main-area {
                width: 100%;
                margin-left: 0;
                min-height: 100vh;
                height: auto;
                overflow: visible;
            }

            .topbar {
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

            .logout-btn {
                padding: 7px 8px;
            }

            .main-content {
                margin-top: 54px;
                padding: 16px 12px;
                overflow: visible;
                min-height: auto;
            }

            .page-title {
                font-size: 21px;
            }

            .settings-panel {
                padding: 15px;
            }

            .settings-tabs {
                gap: 16px;
                overflow-x: auto;
            }

            .settings-tab {
                font-size: 11px;
            }

            .panel-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .table-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .table-search {
                width: 100%;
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

            <button type="button"
                    class="sidebar-close"
                    id="sidebarClose"
                    aria-label="Tutup menu">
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

            <a href="{{ route('laporan.index') }}" class="menu-link">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan & Rekapitulasi</span>
            </a>
        </div>

        <div class="menu-group">
            <div class="menu-label">ADMINISTRASI</div>

            <a href="{{ route('pengaturan.index') }}" class="menu-link active">
                <i class="bi bi-gear"></i>
                <span>Pengaturan</span>
            </a>
        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 1)) }}
                </div>

                <div style="min-width:0">
                    <div class="user-role">Peran Aktif</div>
                    <div class="user-name">
                        {{ auth()->user()->nama ?? 'Pengguna' }}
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
                <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Buka menu"
                        aria-controls="sidebar"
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

                <!-- TOMBOL LOGOUT: MEMBUKA MODAL KONFIRMASI -->
                <button type="button"
                        class="logout-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#modalLogout">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </button>

            </div>
        </header>

        <!-- KONTEN -->
        <main class="main-content">

            <div class="page-heading">
                <h1 class="page-title">Pengaturan</h1>

            </div>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Data belum dapat diproses.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- TAB PENGATURAN -->
            <div class="settings-tabs" role="tablist">

                <button type="button"
                        class="settings-tab active"
                        id="tabPengguna"
                        data-bs-toggle="tab"
                        data-bs-target="#panelPengguna"
                        role="tab"
                        aria-selected="true">
                    <i class="bi bi-people"></i>
                    Pengaturan Pengguna
                </button>

                <button type="button"
                        class="settings-tab"
                        id="tabTarget"
                        data-bs-toggle="tab"
                        data-bs-target="#panelTarget"
                        role="tab"
                        aria-selected="false">
                    <i class="bi bi-geo-alt"></i>
                    Pengaturan Target
                </button>

                <button type="button"
                        class="settings-tab"
                        id="tabFormat"
                        data-bs-toggle="tab"
                        data-bs-target="#panelFormat"
                        role="tab"
                        aria-selected="false">
                    <i class="bi bi-file-earmark-text"></i>
                    Format Laporan
                </button>

            </div>

            <div class="tab-content">

                <!-- TAB PENGATURAN PENGGUNA -->
                <div class="tab-pane fade show active"
                     id="panelPengguna"
                     role="tabpanel"
                     aria-labelledby="tabPengguna">

                    <section class="settings-panel">

                        <div class="panel-heading">
                            <div>
                                <h2 class="panel-title">Daftar Pengguna</h2>
                                <p class="panel-description">
                                    Kelola akun Ketua PMK dan Staf PMK.
                                </p>
                            </div>

                            <button type="button"
                                    class="primary-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTambahPengguna">
                                <i class="bi bi-plus-lg"></i>
                                Tambah Pengguna
                            </button>
                        </div>

                        <div class="table-toolbar">
                            <div class="table-count">
                                Total {{ $pengguna->count() }} pengguna terdaftar
                            </div>

                            <div class="table-search">
                                <i class="bi bi-search"></i>
                                <input type="text"
                                       id="tableSearch"
                                       placeholder="Cari nama, email, atau role..."
                                       autocomplete="off">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="user-table">

                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:65px">No</th>
                                        <th>Nama Pengguna</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody id="userTableBody">

                                    @forelse($pengguna as $index => $item)

                                        <tr class="user-row">
                                            <td class="text-center">
                                                {{ $index + 1 }}
                                            </td>

                                            <td>
                                                <div class="user-info">
                                                    <div class="table-avatar">
                                                        {{ strtoupper(substr($item->nama, 0, 1)) }}
                                                    </div>

                                                    <div>
                                                        <div class="table-user-name">
                                                            {{ $item->nama }}
                                                        </div>
                                                        <div class="table-user-email">
                                                            ID: {{ $item->id_user }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>{{ $item->email }}</td>

                                            <td>
                                                <span class="role-pill">
                                                    {{ $item->role }}
                                                </span>
                                            </td>

                                            <!-- STATUS AKUN -->
                                            <td class="text-center">
                                                @if($item->aktif)
                                                    <span class="status-pill status-active">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="status-pill status-inactive">
                                                        <i class="bi bi-x-circle me-1"></i>
                                                        Nonaktif
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- AKSI AKUN -->
                                            <td>
                                                <div class="action-group">

                                                    <!-- EDIT -->
                                                    <button type="button"
                                                            class="action-btn"
                                                            title="Edit pengguna"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditPengguna"
                                                            data-id="{{ $item->id_user }}"
                                                            data-nama="{{ $item->nama }}"
                                                            data-email="{{ $item->email }}"
                                                            data-role="{{ $item->role }}">
                                                        <i class="bi bi-pencil-square"></i>
                                                        Edit
                                                    </button>

                                                    <!-- AKTIFKAN / NONAKTIFKAN -->
                                                    @if((int) auth()->id() !== (int) $item->id_user)

                                                        <form action="{{ route('pengaturan.pengguna.status', $item->id_user) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin {{ $item->aktif ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $item->nama }}?')">

                                                            @csrf
                                                            @method('PUT')

                                                            @if($item->aktif)
                                                                <button type="submit"
                                                                        class="action-btn action-disable">
                                                                    <i class="bi bi-toggle-on"></i>
                                                                    Nonaktifkan
                                                                </button>
                                                            @else
                                                                <button type="submit"
                                                                        class="action-btn action-enable">
                                                                    <i class="bi bi-toggle-off"></i>
                                                                    Aktifkan
                                                                </button>
                                                            @endif

                                                        </form>

                                                    @else
                                                        <span class="text-muted small">
                                                            Akun Anda
                                                        </span>
                                                    @endif

                                                </div>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="empty-state">
                                                <i class="bi bi-people fs-4 d-block mb-2"></i>
                                                Belum ada pengguna yang terdaftar.
                                            </td>
                                        </tr>

                                    @endforelse

                                    <tr id="noSearchResult" style="display:none">
                                        <td colspan="6" class="empty-state">
                                            Tidak ada pengguna yang cocok dengan pencarian.
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>

                        <div class="table-note">
                            <i class="bi bi-info-circle"></i>
                            <div>
                                <strong>Informasi:</strong>
                                Akun yang dinonaktifkan tidak dapat digunakan untuk masuk ke sistem.
                                Pengguna yang sedang login tidak dapat menonaktifkan akunnya sendiri.
                            </div>
                        </div>

                    </section>
                </div>

                <!-- TAB PENGATURAN TARGET -->
                <div class="tab-pane fade"
                     id="panelTarget"
                     role="tabpanel"
                     aria-labelledby="tabTarget">

                    <section class="settings-panel">

                        <div class="panel-heading">
                            <div>
                                <h2 class="panel-title">Pengaturan Target UMKM</h2>
                                <p class="panel-description">
                                    Atur target pendataan UMKM untuk setiap kelurahan.
                                </p>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="user-table">

                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:65px">No</th>
                                        <th>Nama Kelurahan</th>
                                        <th class="text-center">Target UMKM</th>
                                        <th class="text-center">UMKM Tercatat</th>
                                        <th class="text-center">Capaian</th>
                                        <th class="text-center">Ubah Target</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($kelurahan as $index => $item)

                                        @php
                                            $target = $item->target_umkm;
                                            $jumlahUmkm = $item->umkm_count;

                                            $persentase = $target > 0
                                                ? round(($jumlahUmkm / $target) * 100, 1)
                                                : 0;
                                        @endphp

                                        <tr>
                                            <td class="text-center">
                                                {{ $index + 1 }}
                                            </td>

                                            <td>
                                                <strong>{{ $item->nama_kelurahan }}</strong>
                                            </td>

                                            <td class="text-center">
                                                {{ number_format($target, 0, ',', '.') }}
                                            </td>

                                            <td class="text-center">
                                                {{ number_format($jumlahUmkm, 0, ',', '.') }}
                                            </td>

                                            <td class="text-center">
                                                @if($target > 0)
                                                    <strong>{{ $persentase }}%</strong>
                                                @else
                                                    <span class="text-muted">Belum ditetapkan</span>
                                                @endif
                                            </td>

                                            <td>
                                                <form action="{{ route('pengaturan.target.update', $item->id_kelurahan) }}"
                                                      method="POST"
                                                      class="d-flex align-items-center gap-2">

                                                    @csrf
                                                    @method('PUT')

                                                    <input type="number"
                                                           name="target_umkm"
                                                           class="form-control"
                                                           min="0"
                                                           value="{{ $target }}"
                                                           required
                                                           style="width:100px;">

                                                    <button type="submit" class="primary-btn">
                                                        <i class="bi bi-save"></i>
                                                        Simpan
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="empty-state">
                                                Belum ada data kelurahan.
                                            </td>
                                        </tr>

                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                        <div class="table-note">
                            <i class="bi bi-info-circle"></i>
                            <div>
                                <strong>Informasi:</strong>
                                Target UMKM dapat diubah sesuai kebutuhan pendataan.
                                Capaian dihitung berdasarkan jumlah UMKM yang telah terdaftar
                                dibandingkan dengan target masing-masing kelurahan.
                            </div>
                        </div>

                    </section>
                </div>

                <!-- TAB FORMAT LAPORAN -->
                <div class="tab-pane fade"
                     id="panelFormat"
                     role="tabpanel"
                     aria-labelledby="tabFormat">

                    <section class="settings-panel">

                        <div class="panel-heading">
                            <div>
                                <h2 class="panel-title">Format Laporan</h2>
                                <p class="panel-description">
                                    Atur identitas dan informasi yang ditampilkan pada laporan.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('pengaturan.format-laporan.update') }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="row">

                                <div class="col-md-12 mb-3">
                                    <label for="judul_laporan" class="form-label">
                                        Judul Laporan
                                    </label>

                                    <input type="text"
                                           name="judul_laporan"
                                           id="judul_laporan"
                                           class="form-control"
                                           value="{{ old('judul_laporan', $formatLaporan->judul_laporan ?? '') }}"
                                           placeholder="Masukkan judul laporan"
                                           maxlength="255"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nama_instansi" class="form-label">
                                        Nama Instansi
                                    </label>

                                    <input type="text"
                                           name="nama_instansi"
                                           id="nama_instansi"
                                           class="form-control"
                                           value="{{ old('nama_instansi', $formatLaporan->nama_instansi ?? '') }}"
                                           placeholder="Contoh: Kecamatan Walantaka"
                                           maxlength="200"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="alamat_instansi" class="form-label">
                                        Alamat Instansi
                                    </label>

                                    <input type="text"
                                           name="alamat_instansi"
                                           id="alamat_instansi"
                                           class="form-control"
                                           value="{{ old('alamat_instansi', $formatLaporan->alamat_instansi ?? '') }}"
                                           placeholder="Masukkan alamat instansi"
                                           maxlength="255"
                                           required>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="penandatangan" class="form-label">
                                        Pejabat Pengesah / Penandatangan
                                    </label>

                                    <input type="text"
                                           name="penandatangan"
                                           id="penandatangan"
                                           class="form-control"
                                           value="{{ old('penandatangan', $formatLaporan->penandatangan ?? '') }}"
                                           placeholder="Masukkan nama pejabat"
                                           maxlength="150"
                                           required>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <div class="p-3 rounded"
                                         style="background:#F5F8FD; border:1px solid #DFE7F1;">

                                        <div class="form-check">
                                            <input type="checkbox"
                                                   name="tampilkan_target"
                                                   id="tampilkan_target"
                                                   value="1"
                                                   class="form-check-input"
                                                   @checked(old(
                                                       'tampilkan_target',
                                                       $formatLaporan->tampilkan_target ?? true
                                                   ))>

                                            <label for="tampilkan_target"
                                                   class="form-check-label"
                                                   style="font-size:12px; color:#526B88; font-weight:600;">
                                                Tampilkan Target UMKM dalam Laporan
                                            </label>
                                        </div>

                                        <div class="form-text mt-2">
                                            Jika dicentang, informasi target UMKM akan
                                            disertakan dalam laporan.
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="primary-btn">
                                    <i class="bi bi-save"></i>
                                    Simpan Format Laporan
                                </button>
                            </div>

                        </form>

                    </section>
                </div>

            </div>

        </main>
    </div>
</div>

<!-- MODAL TAMBAH PENGGUNA -->
<div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('pengaturan.pengguna.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-person-plus me-2"></i>
                        Tambah Pengguna
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label for="namaTambah" class="form-label">Nama Lengkap</label>
                        <input type="text"
                               name="nama"
                               id="namaTambah"
                               class="form-control"
                               placeholder="Masukkan nama lengkap"
                               maxlength="255"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="emailTambah" class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               id="emailTambah"
                               class="form-control"
                               placeholder="contoh@email.com"
                               maxlength="150"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="passwordTambah" class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               id="passwordTambah"
                               class="form-control"
                               placeholder="Minimal 8 karakter"
                               minlength="8"
                               required>

                        <div class="form-text">
                            Password minimal terdiri dari 8 karakter.
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="roleTambah" class="form-label">Role / Hak Akses</label>

                        <select name="role" id="roleTambah" class="form-select" required>
                            <option value="">Pilih role pengguna</option>
                            <option value="Ketua PMK">Ketua PMK</option>
                            <option value="Staf PMK">Staf PMK</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="secondary-btn" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="primary-btn">
                        <i class="bi bi-check-lg"></i>
                        Simpan Pengguna
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT PENGGUNA -->
<div class="modal fade" id="modalEditPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="formEditPengguna"
                  action="{{ route('pengaturan.pengguna.update', ['id_user' => '__ID__']) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Pengguna
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label for="namaEdit" class="form-label">Nama Lengkap</label>
                        <input type="text"
                               name="nama"
                               id="namaEdit"
                               class="form-control"
                               maxlength="255"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="emailEdit" class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               id="emailEdit"
                               class="form-control"
                               maxlength="150"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="passwordEdit" class="form-label">Password Baru</label>
                        <input type="password"
                               name="password"
                               id="passwordEdit"
                               class="form-control"
                               placeholder="Kosongkan jika tidak ingin mengubah password"
                               minlength="8">

                        <div class="form-text">
                            Kosongkan jika password tidak ingin diubah.
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="roleEdit" class="form-label">Role / Hak Akses</label>

                        <select name="role" id="roleEdit" class="form-select" required>
                            <option value="Ketua PMK">Ketua PMK</option>
                            <option value="Staf PMK">Staf PMK</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="secondary-btn" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="primary-btn">
                        <i class="bi bi-check-lg"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI LOGOUT -->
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

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mengisi data pada modal edit pengguna.
    const modalEditPengguna = document.getElementById('modalEditPengguna');

    modalEditPengguna.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const email = button.getAttribute('data-email');
        const role = button.getAttribute('data-role');

        const form = document.getElementById('formEditPengguna');

        const updateUrl = @json(route('pengaturan.pengguna.update', ['id_user' => '__ID__']));

        form.action = updateUrl.replace('__ID__', id);

        document.getElementById('namaEdit').value = nama;
        document.getElementById('emailEdit').value = email;
        document.getElementById('roleEdit').value = role;
        document.getElementById('passwordEdit').value = '';
    });

    // Pencarian data pengguna.
    const tableSearch = document.getElementById('tableSearch');
    const userRows = document.querySelectorAll('.user-row');
    const noSearchResult = document.getElementById('noSearchResult');

    tableSearch.addEventListener('input', function () {
        const searchValue = this.value.toLowerCase().trim();
        let visibleCount = 0;

        userRows.forEach(function (row) {
            const rowText = row.textContent.toLowerCase();
            const isMatch = rowText.includes(searchValue);

            row.style.display = isMatch ? '' : 'none';

            if (isMatch) {
                visibleCount++;
            }
        });

        if (noSearchResult) {
            noSearchResult.style.display =
                visibleCount === 0 && userRows.length > 0 ? '' : 'none';
        }
    });

    // Navigasi sidebar mobile.
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuLinks = document.querySelectorAll('.sidebar .menu-link');

        if (!sidebar || !sidebarToggle || !sidebarClose || !sidebarOverlay) return;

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
            sidebar.classList.contains('open') ? tutupSidebar() : bukaSidebar();
        });

        sidebarClose.addEventListener('click', tutupSidebar);
        sidebarOverlay.addEventListener('click', tutupSidebar);

        menuLinks.forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 700) {
                    tutupSidebar();
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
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