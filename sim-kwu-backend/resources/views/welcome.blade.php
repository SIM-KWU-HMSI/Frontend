@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h1 class="display-3 fw-bold mb-4">
                    <i class="bi bi-shop-window me-3"></i>SIM Kewirausahaan HMSI
                </h1>
                <p class="lead mb-5">
                    Platform digital terintegrasi untuk mengelola produk, transaksi, dan keuangan
                    UKM mahasiswa Sistem Informasi Telkom University Surabaya.
                </p>
                <div class="d-grid gap-3 d-md-flex justify-content-center">
                    @if(!session('user_role'))
                        <a href="/register" class="btn btn-light btn-lg px-5 me-3">
                            <i class="bi bi-person-plus me-2"></i>Mulai Bergabung
                        </a>
                        <a href="/login" class="btn btn-outline-light btn-lg px-5">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </a>
                    @else
                        @if(session('user_role') === 'admin')
                            <a href="/admin/dashboard" class="btn btn-light btn-lg px-5 me-3">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                            </a>
                        @else
                            <a href="/dashboard" class="btn btn-light btn-lg px-5 me-3">
                                <i class="bi bi-house-door me-2"></i>Dashboard User
                            </a>
                        @endif
                        <a href="/catalog" class="btn btn-outline-light btn-lg px-5">
                            <i class="bi bi-shop me-2"></i>Lihat Katalog
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-5">
            <h2 class="fw-bold text-primary display-5 mb-3">
                <i class="bi bi-stars me-2"></i>Fitur Unggulan Sistem
            </h2>
            <p class="text-muted fs-5">Semua yang Anda butuhkan dalam satu platform terintegrasi</p>
        </div>

        <div class="col-md-3 mb-4">
            <div class="feature-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h4 class="card-title text-primary mb-3">Manajemen Produk</h4>
                    <p class="card-text text-muted">
                        Kelola katalog produk, update stok barang, dan pantau inventaris secara real-time.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="feature-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <h4 class="card-title text-primary mb-3">Transaksi Digital</h4>
                    <p class="card-text text-muted">
                        Proses pemesanan online yang aman dengan riwayat transaksi lengkap dan terstruktur.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="feature-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4 class="card-title text-primary mb-3">Laporan Keuangan</h4>
                    <p class="card-text text-muted">
                        Laporan pemasukan, pengeluaran, dan profit otomatis dengan visualisasi grafik interaktif.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="feature-card">
                <div class="card-body text-center p-4">
                    <div class="feature-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <h4 class="card-title text-primary mb-3">Support 24/7</h4>
                    <p class="card-text text-muted">
                        Dukungan customer service melalui WhatsApp, Instagram, dan email untuk bantuan cepat.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- SDGs Section -->
    <div class="row mt-5">
        <div class="col-12 text-center mb-5">
            <h2 class="fw-bold text-primary display-5 mb-3">
                <i class="bi bi-globe-americas me-2"></i>Kontribusi untuk SDGs
            </h2>
            <p class="text-muted fs-5">Mendukung tujuan pembangunan berkelanjutan PBB</p>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow h-100 sdg-card">
                <div class="card-body p-4">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle-icon bg-teal">
                                <i class="bi bi-book"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h4 class="fw-bold mb-3" style="color: #20c997;">SDG 4: Pendidikan Berkualitas</h4>
                            <p class="mb-0 fs-5">
                                Sistem ini menjadi media pembelajaran langsung bagi mahasiswa dalam mengelola
                                usaha berbasis digital dan meningkatkan literasi teknologi di era revolusi industri 4.0.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow h-100 sdg-card">
                <div class="card-body p-4">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle-icon bg-purple">
                                <i class="bi bi-briefcase"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h4 class="fw-bold text-primary mb-3">SDG 8: Pekerjaan Layak & Pertumbuhan Ekonomi</h4>
                            <p class="mb-0 fs-5">
                                Mendorong mahasiswa berwirausaha sejak dini, memperkuat ekonomi kreatif kampus,
                                dan menciptakan lapangan kerja digital yang berkelanjutan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
