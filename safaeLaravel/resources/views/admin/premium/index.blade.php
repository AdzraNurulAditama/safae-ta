
@extends('layouts.layoutsAdmin')

@section('title', 'Verifikasi Buku Premium - Safae')

@section('content')

<style>
    .pv-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px 50px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #263247;
    }

    .pv-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 28px;
    }

    .pv-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #7656d8;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }

    .pv-header h1 {
        font-size: 27px;
        font-weight: 800;
        color: #202b40;
        margin: 0 0 8px;
    }

    .pv-header h1 span {
        color: #7956d8;
    }

    .pv-header p {
        color: #8490a3;
        font-size: 13px;
        margin: 0;
    }

    .pv-header-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0eaff;
        color: #7956d8;
        font-size: 24px;
    }

    .pv-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 17px;
        margin-bottom: 27px;
    }

    .pv-stat-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(30, 41, 59, .035);
    }

    .pv-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .pv-stat-icon.purple { background: #f0eaff; color: #7956d8; }
    .pv-stat-icon.yellow { background: #fff5dc; color: #d69b24; }
    .pv-stat-icon.green { background: #e6f8ef; color: #239b68; }
    .pv-stat-icon.red { background: #ffebeb; color: #dc5c64; }

    .pv-stat-card strong {
        display: block;
        color: #253149;
        font-size: 23px;
        font-weight: 800;
        line-height: 1.3;
    }

    .pv-stat-card span {
        display: block;
        color: #8a95a7;
        font-size: 11px;
        font-weight: 600;
        margin-top: 3px;
    }

    .pv-alert {
        padding: 13px 17px;
        border-radius: 11px;
        margin-bottom: 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .pv-alert.success { background: #e9f8ef; border: 1px solid #c8edd7; color: #208653; }
    .pv-alert.error { background: #fff0f0; border: 1px solid #f5d0d0; color: #c44b55; }
    .pv-alert.info { background: #eef4ff; border: 1px solid #d5e3ff; color: #4168b5; }

    .pv-panel {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(30, 41, 59, .035);
    }

    .pv-panel-header {
        padding: 23px 25px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .pv-panel-header h2 {
        font-size: 17px;
        font-weight: 800;
        color: #29354b;
        margin: 0 0 5px;
    }

    .pv-panel-header h2 i {
        color: #7956d8;
        margin-right: 8px;
    }

    .pv-panel-header p {
        font-size: 12px;
        color: #929bad;
        margin: 0;
    }

    .pv-total-badge {
        background: #f0eaff;
        color: #7956d8;
        border-radius: 20px;
        padding: 8px 13px;
        font-size: 11px;
        font-weight: 800;
    }

    .pv-filter {
        padding: 18px 25px;
        background: #fcfcfe;
        border-bottom: 1px solid #edf0f5;
    }

    .pv-filter form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pv-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .pv-search i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ba5b5;
        font-size: 13px;
    }

    .pv-search input,
    .pv-filter select {
        height: 43px;
        border: 1px solid #e2e7ef;
        border-radius: 9px;
        background: #fff;
        color: #344054;
        font-size: 12px;
        outline: none;
    }

    .pv-search input {
        width: 100%;
        padding: 0 13px 0 39px;
    }

    .pv-filter select {
        min-width: 155px;
        padding: 0 12px;
    }

    .pv-search input:focus,
    .pv-filter select:focus {
        border-color: #9b82e9;
        box-shadow: 0 0 0 3px rgba(121, 86, 216, .09);
    }

    .pv-btn {
        height: 41px;
        border: none;
        border-radius: 9px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
        white-space: nowrap;
    }

    .pv-btn:hover { transform: translateY(-1px); }
    .pv-btn.search { background: #7956d8; color: #fff; }
    .pv-btn.reset { background: #edf0f5; color: #667085; }
    .pv-btn.approve { background: #e5f7ed; color: #218654; }
    .pv-btn.reject { background: #fff0f0; color: #d0525b; }
    .pv-btn.approve:hover { background: #c9efda; }
    .pv-btn.reject:hover { background: #ffdddd; }

    .pv-list {
        padding: 22px 25px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .pv-request-card {
        border: 1px solid #e9edf4;
        border-radius: 13px;
        padding: 18px;
        display: grid;
        grid-template-columns: 85px minmax(0, 1fr) auto;
        gap: 18px;
        align-items: center;
        transition: .2s;
    }

    .pv-request-card:hover {
        border-color: #d8cdf5;
        box-shadow: 0 5px 16px rgba(80, 60, 130, .06);
    }

    .pv-cover {
        width: 85px;
        height: 112px;
        background: #f1f0f8;
        border-radius: 8px;
        overflow: hidden;
    }

    .pv-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .pv-book-info { min-width: 0; }

    .pv-book-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 7px;
    }

    .pv-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .pv-status.pending { background: #fff5dc; color: #c38b1d; }
    .pv-status.approved { background: #e6f8ef; color: #249563; }
    .pv-status.rejected { background: #ffebeb; color: #d0525b; }

    .pv-book-info h3 {
        font-size: 16px;
        color: #29354b;
        font-weight: 800;
        margin: 0 0 8px;
        word-break: break-word;
    }

    .pv-book-info p {
        font-size: 11px;
        color: #818da0;
        margin: 0 0 7px;
    }

    .pv-book-info p i { width: 16px; color: #987de3; }

    .pv-book-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }

    .pv-book-meta span {
        font-size: 10px;
        color: #8b96a8;
    }

    .pv-book-meta i {
        color: #9278da;
        margin-right: 4px;
    }

    .pv-request-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 125px;
    }

    .pv-request-actions form { margin: 0; }
    .pv-request-actions .pv-btn { width: 100%; }

    /* DAFTAR BAB */
    .pv-chapters {
        margin-top: 13px;
        padding-top: 12px;
        border-top: 1px solid #edf0f5;
    }

    .pv-chapters summary {
        color: #7656d8;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        list-style: none;
    }

    .pv-chapters summary::-webkit-details-marker { display: none; }
    .pv-chapters summary i { margin-right: 6px; }

    .pv-chapter-list {
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .pv-chapter-row {
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 8px;
        padding: 10px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .pv-chapter-name {
        min-width: 0;
        font-size: 11px;
        color: #566176;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .pv-chapter-status {
        color: #929bad;
        font-size: 10px;
        white-space: nowrap;
    }

    .pv-chapter-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
    }

    .pv-btn-read {
        border: none;
        background: #eee8ff;
        color: #7656d8;
        border-radius: 7px;
        padding: 7px 10px;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .pv-btn-read:hover { background: #ded3ff; }

    .pv-no-chapter {
        color: #9aa3b2;
        font-size: 11px;
        padding: 8px 0;
    }

    /* =========================================
       POPUP BACA ISI BAB - DESAIN BARU
    ========================================= */

    .pv-reader-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        padding: 24px;
        justify-content: center;
        align-items: center;
        background: rgba(22, 26, 43, .68);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
    }

    .pv-reader-modal.show {
        display: flex;
        animation: pvOverlayIn .22s ease;
    }

    @keyframes pvOverlayIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .pv-reader-box {
        width: 100%;
        max-width: 920px;
        height: 85vh;
        max-height: 850px;
        min-height: 400px;
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 25px 80px rgba(15, 23, 42, .3);
        animation: pvReaderIn .3s cubic-bezier(.2, .8, .2, 1);
    }

    @keyframes pvReaderIn {
        from {
            opacity: 0;
            transform: translateY(20px) scale(.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .pv-reader-header {
        position: relative;
        padding: 25px 30px 23px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        color: #fff;
        background: linear-gradient(115deg, #6545bd 0%, #8565df 55%, #a18be9 100%);
    }

    .pv-reader-header::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: 70px;
        top: -115px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        pointer-events: none;
    }

    .pv-reader-heading {
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .pv-reader-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        border-radius: 20px;
        background: rgba(255,255,255,.15);
        color: rgba(255,255,255,.95);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.1px;
        margin-bottom: 12px;
    }

    .pv-reader-header h3 {
        color: #fff;
        font-size: 21px;
        font-weight: 800;
        line-height: 1.4;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .pv-reader-subtitle {
        color: rgba(255,255,255,.78);
        font-size: 11px;
        margin-top: 6px;
    }

    .pv-reader-close {
        position: relative;
        z-index: 2;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 11px;
        background: rgba(255,255,255,.14);
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: .2s;
    }

    .pv-reader-close:hover {
        background: #fff;
        color: #7656d8;
        transform: rotate(90deg);
    }

    .pv-reader-toolbar {
        min-height: 49px;
        padding: 0 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #fbfaff;
        border-bottom: 1px solid #eeeaf7;
    }

    .pv-reader-toolbar span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #7d6ba8;
        font-size: 10px;
        font-weight: 800;
    }

    .pv-reader-toolbar span:last-child {
        color: #a0a5b3;
        font-weight: 600;
    }

    .pv-reader-body {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 38px 65px 45px;
        background: #fff;
        color: #3d4658;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 16px;
        line-height: 2;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
        scrollbar-width: thin;
        scrollbar-color: #c9b9ef #f7f5fc;
    }

    .pv-reader-body::-webkit-scrollbar {
        width: 7px;
    }

    .pv-reader-body::-webkit-scrollbar-track {
        background: #f7f5fc;
    }

    .pv-reader-body::-webkit-scrollbar-thumb {
        background: #c9b9ef;
        border-radius: 10px;
    }

    .pv-reader-body:focus {
        outline: none;
    }

    .pv-reader-empty {
        min-height: 250px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #a0a7b5;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .pv-reader-empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1ecff;
        color: #8b70d5;
        font-size: 25px;
        margin-bottom: 15px;
    }

    .pv-reader-empty strong {
        color: #586174;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .pv-reader-empty p {
        font-size: 11px;
        margin: 0;
    }

    .pv-reader-footer {
        min-height: 62px;
        padding: 12px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #fcfbff;
        border-top: 1px solid #eeeaf7;
    }

    .pv-reader-footer-info {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #a0a5b3;
        font-size: 10px;
        font-weight: 600;
    }

    .pv-reader-footer-info i {
        color: #9278da;
        font-size: 14px;
    }

    .pv-reader-done {
        border: none;
        border-radius: 9px;
        padding: 10px 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #7956d8;
        color: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .pv-reader-done:hover {
        background: #6342bd;
        transform: translateY(-1px);
        box-shadow: 0 5px 13px rgba(121, 86, 216, .2);
    }

    .pv-empty {
        text-align: center;
        padding: 65px 20px;
    }

    .pv-empty i {
        font-size: 42px;
        color: #c8b9ed;
        margin-bottom: 15px;
    }

    .pv-empty h3 {
        color: #344054;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .pv-empty p {
        color: #98a1b1;
        font-size: 12px;
        margin: 0;
    }

    .pv-pagination {
        padding: 18px 25px;
        border-top: 1px solid #edf0f5;
    }

    .pv-pagination nav {
        display: flex;
        justify-content: center;
    }

    .pv-pagination nav p {
        font-size: 12px;
        color: #8b96a8;
    }

    .pv-pagination nav a,
    .pv-pagination nav span {
        font-size: 12px;
    }

    @media (max-width: 1000px) {
        .pv-stats { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 650px) {
        .pv-page { padding: 20px 13px 35px; }
        .pv-stats { gap: 10px; }

        .pv-stat-card {
            padding: 13px;
            gap: 9px;
        }

        .pv-stat-icon {
            width: 38px;
            height: 38px;
            font-size: 15px;
        }

        .pv-stat-card strong { font-size: 19px; }
        .pv-stat-card span { font-size: 9px; }

        .pv-panel-header,
        .pv-filter,
        .pv-list {
            padding-left: 14px;
            padding-right: 14px;
        }

        .pv-request-card {
            grid-template-columns: 65px minmax(0, 1fr);
            gap: 12px;
            padding: 13px;
        }

        .pv-cover {
            width: 65px;
            height: 90px;
        }

        .pv-book-info h3 { font-size: 13px; }

        .pv-request-actions {
            grid-column: 1 / -1;
            flex-direction: row;
            min-width: 0;
        }

        .pv-request-actions form,
        .pv-request-actions .pv-btn {
            flex: 1;
        }

        .pv-filter form { flex-direction: column; }
        .pv-search { width: 100%; }

        .pv-filter select,
        .pv-filter .pv-btn {
            width: 100%;
        }

        .pv-chapter-row {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .pv-chapter-actions {
            width: 100%;
            justify-content: space-between;
        }

        .pv-reader-modal { padding: 10px; }

        .pv-reader-box {
            height: 92vh;
            max-height: 92vh;
            min-height: 0;
            border-radius: 15px;
        }

        .pv-reader-header { padding: 19px; }
        .pv-reader-header h3 { font-size: 17px; }

        .pv-reader-toolbar { padding: 0 19px; }

        .pv-reader-body {
            padding: 25px 21px 35px;
            font-size: 14px;
            line-height: 1.9;
        }

        .pv-reader-footer {
            padding: 12px 15px;
        }

        .pv-reader-footer-info { font-size: 9px; }
        .pv-reader-done { padding: 10px 12px; }
    }

    @media (max-width: 380px) {
        .pv-reader-footer-info span { display: none; }
    }
</style>

<div class="pv-page">

    {{-- HEADER --}}
    <div class="pv-header">
        <div>
            <span class="pv-eyebrow">
                <i class="fas fa-crown"></i>
                SAFAE ADMIN
            </span>

            <h1>Verifikasi Buku <span>Premium</span></h1>

            <p>
                Periksa dan kelola pengajuan buku yang ingin mendapatkan akses premium.
            </p>
        </div>

        <div class="pv-header-icon">
            <i class="fas fa-file-signature"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="pv-alert success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="pv-alert error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if (session('info'))
        <div class="pv-alert info">
            <i class="fas fa-info-circle"></i>
            {{ session('info') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="pv-stats">
        <div class="pv-stat-card">
            <div class="pv-stat-icon purple">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <strong>{{ $totalRequests ?? 0 }}</strong>
                <span>Total Pengajuan</span>
            </div>
        </div>

        <div class="pv-stat-card">
            <div class="pv-stat-icon yellow">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <strong>{{ $totalPending ?? 0 }}</strong>
                <span>Menunggu Persetujuan</span>
            </div>
        </div>

        <div class="pv-stat-card">
            <div class="pv-stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <strong>{{ $totalApproved ?? 0 }}</strong>
                <span>Disetujui</span>
            </div>
        </div>

        <div class="pv-stat-card">
            <div class="pv-stat-icon red">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <strong>{{ $totalRejected ?? 0 }}</strong>
                <span>Ditolak</span>
            </div>
        </div>
    </div>

    {{-- PANEL PENGAJUAN --}}
    <div class="pv-panel">

        <div class="pv-panel-header">
            <div>
                <h2>
                    <i class="fas fa-clipboard-check"></i>
                    Daftar Pengajuan Premium
                </h2>
                <p>
                    Periksa informasi buku sebelum memberikan persetujuan.
                </p>
            </div>

            <span class="pv-total-badge">
                {{ $requests->total() }} Pengajuan
            </span>
        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <div class="pv-filter">
            <form action="{{ url()->current() }}" method="GET">

                <div class="pv-search">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari judul buku atau nama penulis..."
                        value="{{ request('search') }}"
                    >
                </div>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                        Menunggu
                    </option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                        Disetujui
                    </option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                <button type="submit" class="pv-btn search">
                    <i class="fas fa-search"></i>
                    Cari
                </button>

                <a href="{{ url()->current() }}" class="pv-btn reset">
                    <i class="fas fa-sync-alt"></i>
                    Reset
                </a>
            </form>
        </div>

        {{-- DAFTAR PENGAJUAN --}}
        <div class="pv-list">

            @forelse ($requests as $premiumRequest)

                @php
                    $book = $premiumRequest->book;

                    $coverPath = $book->image_path ?? $book->cover_image ?? null;

                    if ($coverPath) {
                        $coverPath = ltrim($coverPath, '/');

                        if (
                            str_starts_with($coverPath, 'storage/') ||
                            str_starts_with($coverPath, 'images/')
                        ) {
                            $coverUrl = asset($coverPath);
                        } else {
                            $coverUrl = asset('storage/' . $coverPath);
                        }
                    } else {
                        $coverUrl = asset('images/default-book.png');
                    }

                    $statusClass = $premiumRequest->status ?? 'pending';

                    $statusLabel = [
                        'pending' => 'Menunggu Persetujuan',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak'
                    ][$statusClass] ?? ucfirst($statusClass);
                @endphp

                <div class="pv-request-card">

                    {{-- COVER --}}
                    <div class="pv-cover">
                        <img
                            src="{{ $coverUrl }}"
                            alt="{{ $book->title ?? 'Cover buku' }}"
                            onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';"
                        >
                    </div>

                    {{-- INFORMASI BUKU --}}
                    <div class="pv-book-info">

                        <div class="pv-book-top">
                            <span class="pv-status {{ $statusClass }}">
                                @if ($statusClass === 'pending')
                                    <i class="fas fa-clock"></i>
                                @elseif ($statusClass === 'approved')
                                    <i class="fas fa-check-circle"></i>
                                @else
                                    <i class="fas fa-times-circle"></i>
                                @endif

                                {{ $statusLabel }}
                            </span>
                        </div>

                        <h3>
                            {{ $book->title ?? 'Buku tidak ditemukan' }}
                        </h3>

                        <p>
                            <i class="fas fa-user-edit"></i>
                            {{ $premiumRequest->user->name ?? $premiumRequest->user->username ?? 'Penulis tidak diketahui' }}
                        </p>

                        <p>
                            <i class="fas fa-calendar-alt"></i>
                            Diajukan:
                            {{ $premiumRequest->created_at?->format('d M Y, H:i') ?? '-' }}
                        </p>

                        <div class="pv-book-meta">
                            <span>
                                <i class="fas fa-book-open"></i>
                                {{ $book?->chapters?->count() ?? 0 }} Bab
                            </span>

                            <span>
                                <i class="fas fa-tag"></i>
                                {{ $book->genre ?? 'Genre tidak tersedia' }}
                            </span>

                            <span>
                                <i class="fas fa-calendar"></i>
                                {{ $book->year ?? '-' }}
                            </span>
                        </div>

                        {{-- DETAIL BAB --}}
                        @if ($book)
                            <details class="pv-chapters">
                                <summary>
                                    <i class="fas fa-list"></i>
                                    Lihat daftar bab buku
                                </summary>

                                @if ($book->chapters->count() > 0)
                                    <div class="pv-chapter-list">

                                        @foreach ($book->chapters->sortBy('chapter_number') as $index => $chapter)
                                            <div class="pv-chapter-row">

                                                <span class="pv-chapter-name">
                                                    {{ $chapter->chapter_number ?? $index + 1 }}.
                                                    {{ $chapter->title ?? 'Bab ' . ($index + 1) }}
                                                </span>

                                                <div class="pv-chapter-actions">

                                                    <span class="pv-chapter-status">
                                                        {{ ($chapter->status ?? '') === 'published' ? 'Terbit' : 'Draft' }}
                                                    </span>

                                                    <button
                                                        type="button"
                                                        class="pv-btn-read"
                                                        onclick="pvOpenChapter(
                                                            @js($chapter->title ?? 'Bab ' . ($index + 1)),
                                                            @js($chapter->content ?? '')
                                                        )">
                                                        <i class="fas fa-book-reader"></i>
                                                        Lihat Isi
                                                    </button>

                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                @else
                                    <div class="pv-no-chapter">
                                        Belum ada bab pada buku ini.
                                    </div>
                                @endif
                            </details>
                        @endif

                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="pv-request-actions">

                        @if ($premiumRequest->status === 'pending' && $book)

                            <form
                                action="{{ url('/admin/premium/' . $premiumRequest->id . '/approve') }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan premium buku ini?')"
                            >
                                @csrf

                                <button type="submit" class="pv-btn approve">
                                    <i class="fas fa-check"></i>
                                    Setujui
                                </button>
                            </form>

                            <form
                                action="{{ url('/admin/premium/' . $premiumRequest->id . '/reject') }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan premium buku ini?')"
                            >
                                @csrf

                                <button type="submit" class="pv-btn reject">
                                    <i class="fas fa-times"></i>
                                    Tolak
                                </button>
                            </form>

                        @elseif ($premiumRequest->status === 'approved')

                            <span class="pv-status approved">
                                <i class="fas fa-check-circle"></i>
                                Sudah Disetujui
                            </span>

                        @else

                            <span class="pv-status rejected">
                                <i class="fas fa-times-circle"></i>
                                Pengajuan Ditolak
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                <div class="pv-empty">
                    <i class="fas fa-folder-open"></i>

                    <h3>Belum Ada Pengajuan Premium</h3>

                    <p>
                        Pengajuan buku premium dari penulis akan muncul di halaman ini.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($requests->hasPages())
            <div class="pv-pagination">
                {{ $requests->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

{{-- POPUP BACA ISI BAB --}}
<div
    class="pv-reader-modal"
    id="pvReaderModal"
    aria-hidden="true"
>
    <div
        class="pv-reader-box"
        role="dialog"
        aria-modal="true"
        aria-labelledby="pvReaderTitle"
    >

        {{-- HEADER POPUP --}}
        <div class="pv-reader-header">

            <div class="pv-reader-heading">
                <div class="pv-reader-label">
                    <i class="fas fa-book-open"></i>
                    SAFAE ADMIN · PEMERIKSAAN NASKAH
                </div>

                <h3 id="pvReaderTitle">Judul Bab</h3>

                <div class="pv-reader-subtitle">
                    Membaca dan memeriksa isi karya penulis
                </div>
            </div>

            <button
                type="button"
                class="pv-reader-close"
                onclick="pvCloseChapter()"
                aria-label="Tutup popup"
            >
                <i class="fas fa-times"></i>
            </button>

        </div>

        {{-- TOOLBAR --}}
        <div class="pv-reader-toolbar">
            <span>
                <i class="fas fa-file-alt"></i>
                Isi Naskah
            </span>

            <span>
                <i class="fas fa-eye"></i>
                Mode Baca
            </span>
        </div>

        {{-- ISI BAB --}}
        <div
            class="pv-reader-body"
            id="pvReaderContent"
            tabindex="0"
        ></div>

        {{-- FOOTER --}}
        <div class="pv-reader-footer">

            <div class="pv-reader-footer-info">
                <i class="fas fa-book-reader"></i>
                <span>Safae Digital Literacy Platform</span>
            </div>

            <button
                type="button"
                class="pv-reader-done"
                onclick="pvCloseChapter()"
            >
                <i class="fas fa-check"></i>
                Selesai Membaca
            </button>

        </div>

    </div>
</div>

<script>
    function pvOpenChapter(title, content) {
        const modal = document.getElementById('pvReaderModal');
        const titleElement = document.getElementById('pvReaderTitle');
        const contentElement = document.getElementById('pvReaderContent');

        titleElement.textContent = title || 'Judul Bab';

        // Menampilkan isi sebagai teks biasa agar HTML/JavaScript
        // dari naskah tidak dijalankan oleh browser.
        contentElement.textContent = '';

        if (content && content.trim() !== '') {
            contentElement.textContent = content;
        } else {
            const emptyState = document.createElement('div');
            emptyState.className = 'pv-reader-empty';

            const icon = document.createElement('div');
            icon.className = 'pv-reader-empty-icon';
            icon.innerHTML = '<i class="fas fa-file-alt"></i>';

            const heading = document.createElement('strong');
            heading.textContent = 'Isi bab belum tersedia';

            const description = document.createElement('p');
            description.textContent = 'Penulis belum menambahkan isi pada bab ini.';

            emptyState.appendChild(icon);
            emptyState.appendChild(heading);
            emptyState.appendChild(description);

            contentElement.appendChild(emptyState);
        }

        contentElement.scrollTop = 0;

        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        // Fokus ke area membaca agar bisa langsung menggunakan keyboard.
        contentElement.focus();
    }

    function pvCloseChapter() {
        const modal = document.getElementById('pvReaderModal');

        if (!modal) return;

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // Tutup popup jika area gelap di luar kotak diklik.
    document.getElementById('pvReaderModal').addEventListener('click', function(event) {
        if (event.target === this) {
            pvCloseChapter();
        }
    });

    // Tutup popup dengan tombol Escape.
    document.addEventListener('keydown', function(event) {
        const modal = document.getElementById('pvReaderModal');

        if (event.key === 'Escape' && modal.classList.contains('show')) {
            pvCloseChapter();
        }
    });
</script>

@endsection
