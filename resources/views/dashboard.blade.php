@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Dashboard</h1>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-white-50">Total Pelanggan</h6>
                        <h2 class="card-title mb-0">0</h2>
                    </div>
                    <div class="fs-1">👥</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-white-50">Transaksi Hari Ini</h6>
                        <h2 class="card-title mb-0">0</h2>
                    </div>
                    <div class="fs-1">💳</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-white-50">Pendapatan Bulan Ini</h6>
                        <h2 class="card-title mb-0">Rp 0</h2>
                    </div>
                    <div class="fs-1">💰</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <h3 class="mb-3">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-muted mb-4">
                    Sistem manajemen WiFi business Anda siap digunakan.
                </p>
                
                <div class="row g-3 mt-4">
                    <div class="col-md-4">
                        <a href="#" class="btn btn-outline-primary w-100">
                            <div class="py-2">
                                <div class="fs-1 mb-2">📝</div>
                                <div>Tambah Transaksi</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="#" class="btn btn-outline-success w-100">
                            <div class="py-2">
                                <div class="fs-1 mb-2">👥</div>
                                <div>Kelola Pelanggan</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="#" class="btn btn-outline-info w-100">
                            <div class="py-2">
                                <div class="fs-1 mb-2">📊</div>
                                <div>Lihat Report</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Aktivitas Terakhir</h5>
            </div>
            <div class="card-body">
                <div class="text-center text-muted py-4">
                    <p>Belum ada aktivitas</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
