<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Data UMKM - SIP-UMKM</title>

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
            height: 100%;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            background: #F1F6FE;
            color: #152D4D;
        }

        /* LAYOUT UTAMA */
        .app-shell {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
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

        .brand-fallback {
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
            height: 100vh;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        /* HEADER - DISESUAIKAN DENGAN DASHBOARD */
        .topbar {
            height: 60px;
            min-height: 60px;
            width: 100%;
            padding: 0 24px;
            background: white;
            border-bottom: 1px solid #E5ECF5;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 20px;
            position: relative;
            z-index: 900;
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

        /* KONTEN */
        .main-content {
            flex: 1;
            min-height: 0;
            padding: 24px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .main-content::-webkit-scrollbar {
            width: 7px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: #C8D5E5;
            border-radius: 10px;
        }

        .page-heading {
            min-height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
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

        .add-button {
            min-width: 140px;
            height: 40px;
            padding: 0 14px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            background: #1054B9;
            border: none;
            border-radius: 6px;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .add-button:hover {
            background: #0B438F;
            color: #FFFFFF;
        }

        /* PANEL TABEL */
        .table-panel {
            width: 100%;
            padding: 20px;
            background: #FFFFFF;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
        }

        /* PENCARIAN */
        .search-data {
            width: 100%;
            height: 40px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            color: #7B8DA5;
            margin-bottom: 14px;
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

        /* FILTER */
        .filter-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 15px;
            margin-bottom: 14px;
        }

        .filter-field {
            width: 200px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-field label {
            color: #152D4D;
            font-size: 13px;
            font-weight: 700;
        }

        .filter-field select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            background: #FFFFFF;
            color: #152D4D;
            font-size: 13px;
            outline: none;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
        }

        .reset-button,
        .filter-button {
            height: 40px;
            padding: 0 14px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .reset-button {
            width: 68px;
            color: #152D4D;
            background: #FFFFFF;
            border: 1px solid #DFE7F1;
        }

        .filter-button {
            width: 57px;
            color: #FFFFFF;
            background: #1054B9;
            border: 1px solid #1054B9;
        }

        .reset-button:hover {
            background: #F7FAFE;
        }

        .filter-button:hover {
            background: #0B438F;
        }

        /* JUMLAH DATA */
        .table-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 30px;
            margin-bottom: 14px;
        }

        .per-page {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7B8DA5;
            font-size: 12px;
        }

        .per-page select {
            width: 65px;
            height: 30px;
            padding: 0 8px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            background: white;
            color: #152D4D;
            font-size: 13px;
        }

        .pagination-info {
            color: #7B8DA5;
            font-size: 12px;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .umkm-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .umkm-table th {
            height: 36px;
            padding: 0 10px;
            background: #EAF2FF;
            color: #41648F;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .umkm-table td {
            height: 48px;
            padding: 0 10px;
            border-bottom: 1px solid #DFE7F1;
            color: #152D4D;
            font-size: 13px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .umkm-table tbody tr:last-child td {
            border-bottom: none;
        }

        .umkm-table th:nth-child(1),
        .umkm-table td:nth-child(1) {
            width: 50px;
        }

        .umkm-table th:nth-child(2),
        .umkm-table td:nth-child(2) {
            width: 125px;
        }

        .umkm-table th:nth-child(3),
        .umkm-table td:nth-child(3) {
            width: 210px;
        }

        .umkm-table th:nth-child(4),
        .umkm-table td:nth-child(4) {
            width: 150px;
        }

        .umkm-table th:nth-child(5),
        .umkm-table td:nth-child(5) {
            width: 145px;
        }

        .umkm-table th:nth-child(6),
        .umkm-table td:nth-child(6) {
            width: 220px;
        }

        .umkm-table th:nth-child(7),
        .umkm-table td:nth-child(7) {
            width: 102px;
        }

        .business-name {
            font-weight: 700;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .action-group form {
            margin: 0;
        }

        .action-button {
            width: 27px;
            height: 27px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            text-decoration: none;
        }

        .action-view {
            color: #5790C8;
            background: #EAF2FF;
        }

        .action-edit {
            color: #378FB3;
            background: #DEF1FA;
        }

        .action-delete {
            color: #C83D43;
            background: #FFE5E6;
        }

        .empty-row {
            height: 100px !important;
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

        /* MODAL TAMBAH DAN EDIT */
        .modal-umkm .modal-dialog {
            max-width: 900px;
            width: calc(100% - 24px);
            height: calc(100% - 32px);
            margin: 16px auto;
        }

        .modal-umkm .modal-content {
            height: 100%;
            display: flex;
            flex-direction: column;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(0,0,0,.2);
        }

        .modal-umkm .modal-header {
            min-height: 58px;
            flex-shrink: 0;
            background: #1054B9;
            padding: 12px 20px;
            border-bottom: none;
        }

        .modal-umkm .modal-title {
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        /* FORM MODAL */
        .modal-umkm #formUmkm {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
            overflow: hidden;
        }

        .modal-umkm .modal-body {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 20px;
            background: #F7FAFE;
        }

        .modal-hint {
            color: #7B8DA5;
            font-size: 12px;
            margin-bottom: 16px;
        }

        .form-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-card {
            padding: 18px;
            background: #FFFFFF;
            border: 1px solid #DFE7F1;
            border-radius: 9px;
            min-width: 0;
        }

        .form-card-title {
            color: #1054B9;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .form-group-umkm {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 15px;
        }

        .form-group-umkm label,
        .form-label-umkm {
            color: #152D4D;
            font-size: 12px;
            font-weight: 700;
        }

        .form-control-umkm,
        .form-select-umkm {
            width: 100%;
            min-height: 38px;
            padding: 9px 11px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            background: #FFFFFF;
            color: #152D4D;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            outline: none;
        }

        .form-control-umkm:focus,
        .form-select-umkm:focus {
            border-color: #1054B9;
            box-shadow: 0 0 0 3px rgba(16,84,185,.10);
        }

        textarea.form-control-umkm {
            min-height: 85px;
            resize: vertical;
        }

        .form-two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .checkbox-section {
            margin-top: 12px;
        }

        .checkbox-list {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 9px;
        }

        .checkbox-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 9px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            background: #F7FAFE;
            color: #41648F;
            font-size: 11px;
            cursor: pointer;
        }

        .checkbox-pill input {
            accent-color: #1054B9;
            cursor: pointer;
        }

        /* FOOTER MODAL */
        .modal-umkm .modal-footer {
            min-height: 68px;
            flex-shrink: 0;
            padding: 12px 20px;
            border-top: 1px solid #DFE7F1;
            background: #FFFFFF;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
        }

        .modal-cancel-button {
            height: 34px;
            padding: 0 14px;
            background: #FFFFFF;
            color: #587497;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .modal-save-button {
            height: 34px;
            padding: 0 16px;
            background: #1054B9;
            color: #FFFFFF;
            border: 1px solid #1054B9;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .modal-save-button:hover {
            background: #0B4296;
            color: #FFFFFF;
        }

        .modal-cancel-button:hover {
            background: #F2F6FC;
        }

        /* PESAN VALIDASI */
        .validation-alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 6px;
            font-size: 12px;
        }

        .validation-alert ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        /* MODAL DETAIL UMKM */
        .modal-detail .modal-dialog {
            width: calc(100% - 24px);
            max-width: 900px;
            height: 560px;
            margin: auto;
        }

        .modal-detail .modal-content {
            width: 100%;
            height: 560px;
            display: flex;
            flex-direction: column;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background: #FFFFFF;
            box-shadow: 0 14px 36px rgba(0,0,0,.2);
        }

        .modal-detail .modal-header {
            height: 58px;
            min-height: 58px;
            flex-shrink: 0;
            padding: 0 20px;
            display: flex;
            align-items: center;
            background: #1054B9;
            border: none;
        }

        .modal-detail .modal-title {
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
        }

        .modal-detail .modal-body {
            flex: 1;
            min-height: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow-y: auto;
            background: #FFFFFF;
        }

        .detail-identity-card {
            min-height: 108px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            background: #F8FBFF;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
        }

        .detail-identity-icon {
            width: 58px;
            height: 58px;
            min-width: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EAF2FF;
            border-radius: 10px;
            color: #1054B9;
            font-size: 27px;
        }

        .detail-identity-info {
            flex: 1;
            min-width: 0;
        }

        .detail-business-name {
            color: #152D4D;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .detail-business-subtitle {
            color: #7B8DA5;
            font-size: 13px;
        }

        .detail-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #E7F8EF;
            color: #218653;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .detail-status i {
            font-size: 12px;
        }

        .detail-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            min-height: 270px;
        }

        .detail-info-card {
            min-width: 0;
            padding: 16px;
            background: #FBFDFF;
            border: 1px solid #DFE7F1;
            border-radius: 10px;
        }

        .detail-card-title {
            color: #152D4D;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .detail-info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 6px 0;
            border-bottom: 1px solid #EDF1F6;
            font-size: 12px;
        }

        .detail-info-row:last-child {
            border-bottom: none;
        }

        .detail-info-label {
            flex: 0 0 42%;
            color: #7B8DA5;
        }

        .detail-info-value {
            flex: 1;
            color: #152D4D;
            font-weight: 700;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .detail-info-value.multiline {
            white-space: normal;
        }

        .modal-detail .modal-footer {
            height: 68px;
            min-height: 68px;
            flex-shrink: 0;
            padding: 0 20px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            background: #FFFFFF;
            border-top: 1px solid #DFE7F1;
        }

        .detail-footer-close {
            width: 55px;
            height: 40px;
            border: 1px solid #1054B9;
            border-radius: 6px;
            background: #1054B9;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 600;
        }

        .detail-footer-close:hover {
            background: #0B4296;
        }

        /* MODAL KONFIRMASI HAPUS */
        .modal-delete .modal-dialog {
            max-width: 430px;
            width: calc(100% - 24px);
        }

        .modal-delete .modal-content {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(0,0,0,.2);
        }

        .delete-modal-body {
            padding: 28px 25px 20px;
            text-align: center;
        }

        .delete-warning-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #FFE9EA;
            color: #C83D43;
            font-size: 27px;
        }

        .delete-modal-title {
            color: #152D4D;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .delete-modal-description {
            color: #7B8DA5;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .delete-business-name {
            display: block;
            margin-top: 7px;
            color: #152D4D;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .delete-modal-footer {
            padding: 14px 20px 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            border: none;
        }

        .delete-cancel-button {
            height: 38px;
            min-width: 100px;
            border: 1px solid #DFE7F1;
            border-radius: 6px;
            background: #FFFFFF;
            color: #587497;
            font-size: 12px;
            font-weight: 600;
        }

        .delete-confirm-button {
            height: 38px;
            min-width: 115px;
            border: 1px solid #C83D43;
            border-radius: 6px;
            background: #C83D43;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 600;
        }

        .delete-cancel-button:hover {
            background: #F2F6FC;
        }

        .delete-confirm-button:hover {
            background: #A92E34;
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
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .main-content {
                padding: 18px;
            }

            .page-heading {
                flex-wrap: wrap;
            }

            .table-panel {
                padding: 14px;
            }

            .filter-row {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 700px) {
            /* SIDEBAR HP: DRAWER */
            .sidebar {
                width: 270px;
                max-width: 85%;
                transform: translateX(-105%);
                visibility: hidden;
                transition: transform .3s ease, visibility .3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
                visibility: visible;
            }

            .sidebar-close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar-close:hover {
                color: #C6D7F0;
            }

            .main-area {
                width: 100%;
                margin-left: 0;
            }

            /* HEADER HP */
            .topbar {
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

            .main-content {
                padding: 14px;
            }

            .page-title {
                font-size: 21px;
            }

            .filter-field {
                width: 100%;
            }

            .form-layout {
                grid-template-columns: 1fr;
            }

            .modal-umkm .modal-dialog {
                width: calc(100% - 16px);
                height: calc(100% - 16px);
                margin: 8px auto;
            }

            .modal-umkm .modal-body {
                padding: 14px;
            }

            .form-card {
                padding: 13px;
            }

            .form-two-column {
                gap: 8px;
            }

            /* RESPONSIVE MODAL DETAIL */
            .modal-detail .modal-dialog {
                width: calc(100% - 16px);
                height: calc(100% - 24px);
                margin: 12px auto;
            }

            .modal-detail .modal-content {
                height: 100%;
            }

            .modal-detail .modal-body {
                padding: 14px;
            }

            .detail-identity-card {
                padding: 12px;
                flex-wrap: wrap;
            }

            .detail-business-name {
                font-size: 16px;
            }

            .detail-cards {
                grid-template-columns: 1fr;
            }

            .detail-info-card {
                padding: 13px;
            }

            .detail-status {
                margin-left: 72px;
            }
        }

        @media (max-width: 420px) {
            .detail-identity-icon {
                width: 48px;
                height: 48px;
                min-width: 48px;
            }

            .detail-status {
                margin-left: 0;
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
                <div class="brand-fallback">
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

            <a href="{{ route('data-umkm.index') }}" class="menu-link active">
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

        <!-- HEADER SAMA DENGAN DASHBOARD -->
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

        <!-- KONTEN HALAMAN -->
        <main class="main-content">

            <!-- JUDUL HALAMAN -->
            <div class="page-heading">

                <div>
                    <h1 class="page-title">Arsip Data UMKM</h1>
                </div>

                @if(auth()->user()->role === 'Staf PMK')
                    <button
                        type="button"
                        class="add-button"
                        onclick="bukaModalTambah()"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Tambah UMKM
                    </button>
                @endif

            </div>

            <!-- PESAN SUKSES -->
            @if(session('success'))
                <div class="alert alert-success validation-alert" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- PESAN VALIDASI -->
            @if($errors->any())
                <div class="alert alert-danger validation-alert">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul class="mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- PANEL DATA -->
            <section class="table-panel">

                <!-- PENCARIAN DAN FILTER -->
                <form action="{{ route('data-umkm.index') }}" method="GET">

                    <div class="search-data">
                        <i class="bi bi-search"></i>
                        <input
                            type="text"
                            name="cari"
                            value="{{ request('cari') }}"
                            placeholder="Cari berdasarkan NIB, nama usaha, pemilik, nomor HP, atau alamat..."
                        >
                    </div>

                    <div class="filter-row">

                        <div class="filter-field">
                            <label for="kelurahan_id">Filter Kelurahan</label>

                            <select name="kelurahan_id" id="kelurahan_id">
                                <option value="">Semua Kelurahan</option>

                                @foreach($kelurahan as $itemKelurahan)
                                    <option
                                        value="{{ $itemKelurahan->id_kelurahan }}"
                                        {{ request('kelurahan_id') == $itemKelurahan->id_kelurahan ? 'selected' : '' }}
                                    >
                                        {{ $itemKelurahan->nama_kelurahan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-actions">
                            <a href="{{ route('data-umkm.index') }}" class="reset-button">
                                Reset
                            </a>

                            <button type="submit" class="filter-button">
                                Cari
                            </button>
                        </div>

                    </div>

                </form>

                <!-- JUMLAH DATA -->
                <div class="table-info-row">

                    <form
                        action="{{ route('data-umkm.index') }}"
                        method="GET"
                        class="per-page"
                    >
                        <input
                            type="hidden"
                            name="cari"
                            value="{{ request('cari') }}"
                        >

                        <input
                            type="hidden"
                            name="kelurahan_id"
                            value="{{ request('kelurahan_id') }}"
                        >

                        <label for="per_page">Jumlah data</label>

                        <select
                            name="per_page"
                            id="per_page"
                            onchange="this.form.submit()"
                        >
                            <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>
                                5
                            </option>

                            <option value="10" {{ request('per_page', 5) == 10 ? 'selected' : '' }}>
                                10
                            </option>

                            <option value="25" {{ request('per_page', 5) == 25 ? 'selected' : '' }}>
                                25
                            </option>

                            <option value="50" {{ request('per_page', 5) == 50 ? 'selected' : '' }}>
                                50
                            </option>
                        </select>

                        <span>per halaman</span>
                    </form>

                    <div class="pagination-info">
                        Menampilkan {{ $umkm->firstItem() ?? 0 }}
                        - {{ $umkm->lastItem() ?? 0 }}
                        dari {{ $umkm->total() }} data
                    </div>

                </div>

                <!-- TABEL -->
                <div class="table-responsive">

                    <table class="umkm-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIB</th>
                                <th>Nama Usaha</th>
                                <th>Nama Pemilik</th>
                                <th>No. HP</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($umkm as $index => $item)

                                <tr>
                                    <td>
                                        {{ $umkm->firstItem() + $index }}
                                    </td>

                                    <td>
                                        {{ $item->nib ?: '-' }}
                                    </td>

                                    <td class="business-name" title="{{ $item->nama_usaha }}">
                                        {{ $item->nama_usaha }}
                                    </td>

                                    <td title="{{ $item->nama_pemilik }}">
                                        {{ $item->nama_pemilik }}
                                    </td>

                                    <td>
                                        {{ $item->no_hp ?: '-' }}
                                    </td>

                                    <td title="{{ $item->alamat }}">
                                        {{ $item->alamat ?: '-' }}
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            <!-- DETAIL UMKM -->
                                            <button
                                                type="button"
                                                class="action-button action-view"
                                                title="Detail UMKM"
                                                data-umkm="{{ json_encode([
                                                    'id' => $item->id_umkm,
                                                    'nama_usaha' => $item->nama_usaha,
                                                    'nama_pemilik' => $item->nama_pemilik,
                                                    'no_hp' => $item->no_hp,
                                                    'kelurahan' => $item->kelurahan->nama_kelurahan ?? '-',
                                                    'alamat' => $item->alamat,
                                                    'nib' => $item->nib,
                                                    'kbli' => $item->kbli,
                                                    'modal_usaha' => $item->modal_usaha,
                                                    'omzet' => $item->omzet,
                                                    'nilai_investasi' => $item->nilai_investasi,
                                                    'tenaga_kerja_laki' => $item->tenaga_kerja_laki,
                                                    'tenaga_kerja_perempuan' => $item->tenaga_kerja_perempuan,
                                                    'total_tenaga_kerja' => (int) $item->tenaga_kerja_laki + (int) $item->tenaga_kerja_perempuan,
                                                    'pemasaran' => $item->pemasaran->pluck('nama_pemasaran')->values(),
                                                    'bahan_baku' => $item->bahanBaku->pluck('nama_bahan_baku')->values(),
                                                ]) }}"
                                                onclick="bukaModalDetail(this)"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            <!-- EDIT -->
                                            @if(auth()->user()->role === 'Staf PMK')
                                                <button
                                                    type="button"
                                                    class="action-button action-edit"
                                                    title="Edit UMKM"
                                                    data-umkm="{{ json_encode([
                                                        'id' => $item->id_umkm,
                                                        'nama_usaha' => $item->nama_usaha,
                                                        'nama_pemilik' => $item->nama_pemilik,
                                                        'no_hp' => $item->no_hp,
                                                        'kelurahan_id' => $item->kelurahan_id,
                                                        'alamat' => $item->alamat,
                                                        'nib' => $item->nib,
                                                        'kbli' => $item->kbli,
                                                        'modal_usaha' => $item->modal_usaha,
                                                        'omzet' => $item->omzet,
                                                        'nilai_investasi' => $item->nilai_investasi,
                                                        'tenaga_kerja_laki' => $item->tenaga_kerja_laki,
                                                        'tenaga_kerja_perempuan' => $item->tenaga_kerja_perempuan,
                                                        'pemasaran' => $item->pemasaran->pluck('id_pemasaran')->values(),
                                                        'bahan_baku' => $item->bahanBaku->pluck('id_bahan_baku')->values(),
                                                    ]) }}"
                                                    onclick="bukaModalEdit(this)"
                                                >
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                <!-- HAPUS -->
                                                <button
                                                    type="button"
                                                    class="action-button action-delete"
                                                    title="Hapus UMKM"
                                                    data-nama="{{ $item->nama_usaha }}"
                                                    data-action="{{ route('data-umkm.destroy', $item->id_umkm) }}"
                                                    onclick="bukaModalHapus(this)"
                                                >
                                                    <i class="bi bi-trash2"></i>
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty-row">
                                        <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                        Tidak ada data UMKM yang ditemukan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINASI -->
                <div class="pagination-wrapper">
                    {{ $umkm->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>

            </section>

        </main>

    </div>

</div>

<!-- MODAL TAMBAH DAN EDIT UMKM -->
<div
    class="modal fade modal-umkm"
    id="modalUmkm"
    tabindex="-1"
    aria-labelledby="modalUmkmLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalUmkmLabel">
                    Tambah Data UMKM
                </h5>
            </div>

            <form
                action="{{ route('data-umkm.store') }}"
                method="POST"
                id="formUmkm"
            >
                @csrf

                <input
                    type="hidden"
                    name="_method"
                    id="formMethod"
                    value="PUT"
                    disabled
                >

                <!-- PENANDA ID DATA YANG SEDANG DIEDIT -->
                <input
                    type="hidden"
                    name="edit_id"
                    id="editId"
                    value=""
                >

                <div class="modal-body">

                    <p class="modal-hint">
                        Lengkapi informasi usaha UMKM pada formulir berikut.
                        Kolom bertanda (*) wajib diisi.
                    </p>

                    <div class="form-layout">

                        <!-- KOLOM KIRI -->
                        <div class="form-card">

                            <h6 class="form-card-title">
                                Identitas Usaha
                            </h6>

                            <div class="form-group-umkm">
                                <label for="nama_usaha">Nama Usaha *</label>
                                <input
                                    type="text"
                                    class="form-control-umkm"
                                    id="nama_usaha"
                                    name="nama_usaha"
                                    placeholder="Masukkan nama usaha"
                                    required
                                    maxlength="255"
                                >
                            </div>

                            <div class="form-group-umkm">
                                <label for="nama_pemilik">Nama Pemilik *</label>
                                <input
                                    type="text"
                                    class="form-control-umkm"
                                    id="nama_pemilik"
                                    name="nama_pemilik"
                                    placeholder="Masukkan nama pemilik"
                                    required
                                    maxlength="255"
                                >
                            </div>

                            <div class="form-group-umkm">
                                <label for="no_hp">No. HP</label>
                                <input
                                    type="text"
                                    class="form-control-umkm"
                                    id="no_hp"
                                    name="no_hp"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="20"
                                >
                            </div>

                            <div class="form-group-umkm">
                                <label for="form_kelurahan_id">Kelurahan *</label>
                                <select
                                    class="form-select-umkm"
                                    id="form_kelurahan_id"
                                    name="kelurahan_id"
                                    required
                                >
                                    <option value="">Pilih Kelurahan</option>

                                    @foreach($kelurahan as $itemKelurahan)
                                        <option value="{{ $itemKelurahan->id_kelurahan }}">
                                            {{ $itemKelurahan->nama_kelurahan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group-umkm">
                                <label for="alamat">Alamat *</label>
                                <textarea
                                    class="form-control-umkm"
                                    id="alamat"
                                    name="alamat"
                                    placeholder="Masukkan alamat lengkap usaha"
                                    required
                                ></textarea>
                            </div>

                        </div>

                        <!-- KOLOM KANAN -->
                        <div class="form-card">

                            <h6 class="form-card-title">
                                Informasi Usaha
                            </h6>

                            <div class="form-two-column">

                                <div class="form-group-umkm">
                                    <label for="nib">NIB</label>
                                    <input
                                        type="text"
                                        class="form-control-umkm"
                                        id="nib"
                                        name="nib"
                                        placeholder="Nomor NIB"
                                        maxlength="50"
                                    >
                                </div>

                                <div class="form-group-umkm">
                                    <label for="kbli">KBLI</label>
                                    <input
                                        type="text"
                                        class="form-control-umkm"
                                        id="kbli"
                                        name="kbli"
                                        placeholder="Kode KBLI"
                                        maxlength="50"
                                    >
                                </div>

                            </div>

                            <div class="form-two-column">

                                <div class="form-group-umkm">
                                    <label for="modal_usaha">Modal Usaha</label>
                                    <input
                                        type="number"
                                        step="any"
                                        min="0"
                                        class="form-control-umkm"
                                        id="modal_usaha"
                                        name="modal_usaha"
                                        placeholder="0"
                                    >
                                </div>

                                <div class="form-group-umkm">
                                    <label for="omzet">Omzet</label>
                                    <input
                                        type="number"
                                        step="any"
                                        min="0"
                                        class="form-control-umkm"
                                        id="omzet"
                                        name="omzet"
                                        placeholder="0"
                                    >
                                </div>

                            </div>

                            <div class="form-group-umkm">
                                <label for="nilai_investasi">Nilai Investasi</label>
                                <input
                                    type="number"
                                    step="any"
                                    min="0"
                                    class="form-control-umkm"
                                    id="nilai_investasi"
                                    name="nilai_investasi"
                                    placeholder="Masukkan nilai investasi"
                                >
                            </div>

                            <div class="form-two-column">

                                <div class="form-group-umkm">
                                    <label for="tenaga_kerja_laki">
                                        Tenaga Kerja Laki-laki
                                    </label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        class="form-control-umkm"
                                        id="tenaga_kerja_laki"
                                        name="tenaga_kerja_laki"
                                        placeholder="0"
                                    >
                                </div>

                                <div class="form-group-umkm">
                                    <label for="tenaga_kerja_perempuan">
                                        Tenaga Kerja Perempuan
                                    </label>
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        class="form-control-umkm"
                                        id="tenaga_kerja_perempuan"
                                        name="tenaga_kerja_perempuan"
                                        placeholder="0"
                                    >
                                </div>

                            </div>

                            <!-- PEMASARAN -->
                            <div class="checkbox-section">

                                <label class="form-label-umkm">
                                    Pemasaran
                                </label>

                                <div class="checkbox-list">

                                    @foreach($pemasaran as $itemPemasaran)
                                        <label class="checkbox-pill">
                                            <input
                                                type="checkbox"
                                                name="pemasaran[]"
                                                value="{{ $itemPemasaran->id_pemasaran }}"
                                            >
                                            {{ $itemPemasaran->nama_pemasaran }}
                                        </label>
                                    @endforeach

                                    @if($pemasaran->isEmpty())
                                        <small class="text-muted">
                                            Belum ada pilihan pemasaran.
                                        </small>
                                    @endif

                                </div>

                            </div>

                            <!-- BAHAN BAKU -->
                            <div class="checkbox-section">

                                <label class="form-label-umkm">
                                    Bahan Baku
                                </label>

                                <div class="checkbox-list">

                                    @foreach($bahanBaku as $itemBahan)
                                        <label class="checkbox-pill">
                                            <input
                                                type="checkbox"
                                                name="bahan_baku[]"
                                                value="{{ $itemBahan->id_bahan_baku }}"
                                            >
                                            {{ $itemBahan->nama_bahan_baku }}
                                        </label>
                                    @endforeach

                                    @if($bahanBaku->isEmpty())
                                        <small class="text-muted">
                                            Belum ada pilihan bahan baku.
                                        </small>
                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- FOOTER MODAL -->
                <div class="modal-footer">

                    <button
                        type="button"
                        class="modal-cancel-button"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="modal-save-button"
                        id="tombolSimpan"
                    >
                        <i class="bi bi-check-lg me-1"></i>
                        Simpan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<!-- MODAL DETAIL UMKM -->
<div
    class="modal fade modal-detail"
    id="modalDetailUmkm"
    tabindex="-1"
    aria-labelledby="modalDetailUmkmLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalDetailUmkmLabel">
                    Detail Data UMKM
                </h5>
            </div>

            <div class="modal-body">

                <div class="detail-identity-card">

                    <div class="detail-identity-icon">
                        <i class="bi bi-shop"></i>
                    </div>

                    <div class="detail-identity-info">
                        <div class="detail-business-name" id="detailNamaUsaha">
                            -
                        </div>

                        <div class="detail-business-subtitle">
                            <span id="detailNIBHeader">NIB: -</span>
                            <span class="mx-1">•</span>
                            <span id="detailKelurahanHeader">Kelurahan: -</span>
                        </div>
                    </div>

                    <div class="detail-status">
                        <i class="bi bi-check-circle-fill"></i>
                        Data Terdaftar
                    </div>

                </div>

                <div class="detail-cards">

                    <div class="detail-info-card">

                        <h6 class="detail-card-title">
                            Identitas Usaha
                        </h6>

                        <div class="detail-info-row">
                            <span class="detail-info-label">NIB</span>
                            <span class="detail-info-value" id="detailNIB">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">KBLI</span>
                            <span class="detail-info-value" id="detailKBLI">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Nama Pemilik</span>
                            <span class="detail-info-value" id="detailPemilik">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">No. HP</span>
                            <span class="detail-info-value" id="detailNoHP">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Kelurahan</span>
                            <span class="detail-info-value" id="detailKelurahan">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Alamat</span>
                            <span class="detail-info-value multiline" id="detailAlamat">-</span>
                        </div>

                    </div>

                    <div class="detail-info-card">

                        <h6 class="detail-card-title">
                            Informasi Usaha
                        </h6>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Modal Usaha</span>
                            <span class="detail-info-value" id="detailModalUsaha">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Omzet</span>
                            <span class="detail-info-value" id="detailOmzet">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Nilai Investasi</span>
                            <span class="detail-info-value" id="detailNilaiInvestasi">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Tenaga Kerja Laki-laki</span>
                            <span class="detail-info-value" id="detailTenagaLaki">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Tenaga Kerja Perempuan</span>
                            <span class="detail-info-value" id="detailTenagaPerempuan">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Total Tenaga Kerja</span>
                            <span class="detail-info-value" id="detailTotalTenagaKerja">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Pemasaran</span>
                            <span class="detail-info-value multiline" id="detailPemasaran">-</span>
                        </div>

                        <div class="detail-info-row">
                            <span class="detail-info-label">Bahan Baku</span>
                            <span class="detail-info-value multiline" id="detailBahanBaku">-</span>
                        </div>

                    </div>

                </div>

            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="detail-footer-close"
                    data-bs-dismiss="modal"
                >
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div
    class="modal fade modal-delete"
    id="modalHapusUmkm"
    tabindex="-1"
    aria-labelledby="modalHapusUmkmLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="delete-modal-body">

                <div class="delete-warning-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h5 class="delete-modal-title" id="modalHapusUmkmLabel">
                    Hapus Data UMKM?
                </h5>

                <p class="delete-modal-description">
                    Apakah kamu yakin ingin menghapus data UMKM berikut?
                </p>

                <span class="delete-business-name" id="namaUmkmHapus">
                    -
                </span>

                <p class="delete-modal-description mt-3">
                    Data yang sudah dihapus tidak dapat dikembalikan.
                </p>

            </div>

            <div class="delete-modal-footer">

                <button
                    type="button"
                    class="delete-cancel-button"
                    data-bs-dismiss="modal"
                >
                    Batal
                </button>

                <form
                    action="#"
                    method="POST"
                    id="formHapusUmkm"
                    style="margin: 0;"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="delete-confirm-button"
                    >
                        <i class="bi bi-trash3 me-1"></i>
                        Ya, Hapus
                    </button>
                </form>

            </div>

        </div>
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

<!-- JAVASCRIPT -->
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

<script>
    /* JAVASCRIPT MODAL TAMBAH DAN EDIT */

    const modalUmkmElement = document.getElementById('modalUmkm');
    const modalUmkm = new bootstrap.Modal(modalUmkmElement);

    const formUmkm = document.getElementById('formUmkm');
    const formMethod = document.getElementById('formMethod');
    const modalUmkmLabel = document.getElementById('modalUmkmLabel');
    const tombolSimpan = document.getElementById('tombolSimpan');

    // MEMBUKA MODAL TAMBAH
    function bukaModalTambah() {

        formUmkm.reset();

        document.getElementById('editId').value = '';

        formUmkm.action = "{{ route('data-umkm.store') }}";

        formMethod.disabled = true;

        modalUmkmLabel.textContent = 'Tambah Data UMKM';

        tombolSimpan.innerHTML =
            '<i class="bi bi-check-lg me-1"></i> Simpan';

        document.querySelectorAll(
            'input[name="pemasaran[]"], input[name="bahan_baku[]"]'
        ).forEach(function (checkbox) {
            checkbox.checked = false;
        });

        modalUmkm.show();
    }

    // MEMBUKA MODAL EDIT
    function bukaModalEdit(button) {

        const data = JSON.parse(button.dataset.umkm);

        formUmkm.reset();

        document.getElementById('editId').value = data.id;

        formUmkm.action = "{{ url('/data-umkm') }}/" + data.id;

        formMethod.disabled = false;
        formMethod.value = 'PUT';

        modalUmkmLabel.textContent = 'Edit Data UMKM';

        tombolSimpan.innerHTML =
            '<i class="bi bi-check-lg me-1"></i> Simpan Perubahan';

        // IDENTITAS USAHA
        document.getElementById('nama_usaha').value =
            data.nama_usaha ?? '';

        document.getElementById('nama_pemilik').value =
            data.nama_pemilik ?? '';

        document.getElementById('no_hp').value =
            data.no_hp ?? '';

        document.getElementById('form_kelurahan_id').value =
            data.kelurahan_id ?? '';

        document.getElementById('alamat').value =
            data.alamat ?? '';

        // INFORMASI USAHA
        document.getElementById('nib').value =
            data.nib ?? '';

        document.getElementById('kbli').value =
            data.kbli ?? '';

        document.getElementById('modal_usaha').value =
            data.modal_usaha ?? 0;

        document.getElementById('omzet').value =
            data.omzet ?? 0;

        document.getElementById('nilai_investasi').value =
            data.nilai_investasi ?? 0;

        document.getElementById('tenaga_kerja_laki').value =
            data.tenaga_kerja_laki ?? 0;

        document.getElementById('tenaga_kerja_perempuan').value =
            data.tenaga_kerja_perempuan ?? 0;

        // CHECKBOX PEMASARAN
        document.querySelectorAll(
            'input[name="pemasaran[]"]'
        ).forEach(function (checkbox) {

            checkbox.checked = (data.pemasaran || [])
                .map(String)
                .includes(String(checkbox.value));

        });

        // CHECKBOX BAHAN BAKU
        document.querySelectorAll(
            'input[name="bahan_baku[]"]'
        ).forEach(function (checkbox) {

            checkbox.checked = (data.bahan_baku || [])
                .map(String)
                .includes(String(checkbox.value));

        });

        modalUmkm.show();
    }

    // RESET FORM KETIKA MODAL DITUTUP
    modalUmkmElement.addEventListener('hidden.bs.modal', function () {
        formUmkm.reset();
    });


    /* JAVASCRIPT MODAL DETAIL UMKM */

    const modalDetailUmkmElement =
        document.getElementById('modalDetailUmkm');

    const modalDetailUmkm =
        new bootstrap.Modal(modalDetailUmkmElement);

    function isiTeksDetail(id, value) {

        const elemen = document.getElementById(id);

        if (!elemen) {
            return;
        }

        if (value === null || value === undefined || value === '') {
            elemen.textContent = '-';
        } else {
            elemen.textContent = value;
        }
    }

    // FORMAT RUPIAH
    function formatRupiah(value) {

        const angka = Number(value || 0);

        return 'Rp ' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(angka);
    }

    // MEMBUKA MODAL DETAIL
    function bukaModalDetail(button) {

        const data = JSON.parse(button.dataset.umkm);

        isiTeksDetail('detailNamaUsaha', data.nama_usaha);
        isiTeksDetail('detailNIBHeader', 'NIB: ' + (data.nib || '-'));
        isiTeksDetail(
            'detailKelurahanHeader',
            'Kelurahan: ' + (data.kelurahan || '-')
        );

        // IDENTITAS USAHA
        isiTeksDetail('detailNIB', data.nib);
        isiTeksDetail('detailKBLI', data.kbli);
        isiTeksDetail('detailPemilik', data.nama_pemilik);
        isiTeksDetail('detailNoHP', data.no_hp);
        isiTeksDetail('detailKelurahan', data.kelurahan);
        isiTeksDetail('detailAlamat', data.alamat);

        // INFORMASI USAHA
        isiTeksDetail(
            'detailModalUsaha',
            formatRupiah(data.modal_usaha)
        );

        isiTeksDetail(
            'detailOmzet',
            formatRupiah(data.omzet)
        );

        isiTeksDetail(
            'detailNilaiInvestasi',
            formatRupiah(data.nilai_investasi)
        );

        isiTeksDetail(
            'detailTenagaLaki',
            (data.tenaga_kerja_laki ?? 0) + ' orang'
        );

        isiTeksDetail(
            'detailTenagaPerempuan',
            (data.tenaga_kerja_perempuan ?? 0) + ' orang'
        );

        isiTeksDetail(
            'detailTotalTenagaKerja',
            (data.total_tenaga_kerja ?? 0) + ' orang'
        );

        // DATA RELASI PEMASARAN
        const daftarPemasaran = Array.isArray(data.pemasaran)
            ? data.pemasaran.join(', ')
            : '';

        isiTeksDetail(
            'detailPemasaran',
            daftarPemasaran
        );

        // DATA RELASI BAHAN BAKU
        const daftarBahanBaku = Array.isArray(data.bahan_baku)
            ? data.bahan_baku.join(', ')
            : '';

        isiTeksDetail(
            'detailBahanBaku',
            daftarBahanBaku
        );

        modalDetailUmkm.show();
    }


    /* JAVASCRIPT MODAL KONFIRMASI HAPUS */

    const modalHapusUmkmElement =
        document.getElementById('modalHapusUmkm');

    const modalHapusUmkm =
        new bootstrap.Modal(modalHapusUmkmElement);

    const formHapusUmkm =
        document.getElementById('formHapusUmkm');

    function bukaModalHapus(button) {

        const namaUsaha = button.dataset.nama;
        const actionHapus = button.dataset.action;

        formHapusUmkm.action = actionHapus;

        document.getElementById('namaUmkmHapus').textContent =
            namaUsaha || '-';

        modalHapusUmkm.show();
    }


    /* BUKA KEMBALI MODAL JIKA VALIDASI GAGAL */

    @if($errors->any())
        document.addEventListener('DOMContentLoaded', function () {

            const oldEditId = @json(old('edit_id'));

            if (oldEditId) {
                // Buka kembali form edit
                formUmkm.action = "{{ url('/data-umkm') }}/" + oldEditId;

                formMethod.disabled = false;
                formMethod.value = 'PUT';

                modalUmkmLabel.textContent = 'Edit Data UMKM';

                tombolSimpan.innerHTML =
                    '<i class="bi bi-check-lg me-1"></i> Simpan Perubahan';

                document.getElementById('editId').value = oldEditId;

            } else {
                // Buka kembali form tambah
                bukaModalTambah();
            }

            // Kembalikan input yang sebelumnya diisi
            const oldValues = {
                nama_usaha: @json(old('nama_usaha', '')),
                nama_pemilik: @json(old('nama_pemilik', '')),
                no_hp: @json(old('no_hp', '')),
                kelurahan_id: @json(old('kelurahan_id', '')),
                alamat: @json(old('alamat', '')),
                nib: @json(old('nib', '')),
                kbli: @json(old('kbli', '')),
                modal_usaha: @json(old('modal_usaha', '')),
                omzet: @json(old('omzet', '')),
                nilai_investasi: @json(old('nilai_investasi', '')),
                tenaga_kerja_laki: @json(old('tenaga_kerja_laki', '')),
                tenaga_kerja_perempuan: @json(old('tenaga_kerja_perempuan', ''))
            };

            Object.keys(oldValues).forEach(function (id) {

                const input = document.getElementById(
                    id === 'kelurahan_id' ? 'form_kelurahan_id' : id
                );

                if (input) {
                    input.value = oldValues[id];
                }
            });

            // Kembalikan pilihan checkbox pemasaran
            const oldPemasaran = @json(old('pemasaran', []));

            document.querySelectorAll(
                'input[name="pemasaran[]"]'
            ).forEach(function (checkbox) {

                checkbox.checked = oldPemasaran
                    .map(String)
                    .includes(String(checkbox.value));

            });

            // Kembalikan pilihan checkbox bahan baku
            const oldBahanBaku = @json(old('bahan_baku', []));

            document.querySelectorAll(
                'input[name="bahan_baku[]"]'
            ).forEach(function (checkbox) {

                checkbox.checked = oldBahanBaku
                    .map(String)
                    .includes(String(checkbox.value));

            });

            // Tampilkan modal kembali
            modalUmkm.show();
        });
    @endif

</script>

</body>
</html>