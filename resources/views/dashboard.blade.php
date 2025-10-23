@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="fade-in">
    <div class="dashboard-header">
        <h1 class="dashboard-title">Selamat Datang, {{ $username }}!</h1>
        <p class="dashboard-subtitle">Sistem Informasi Pengelolaan Obat - Apotek PUBG</p>
        <div class="header-decoration"></div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="stats-card card-purple">
                <div class="card-glow"></div>
                <div class="icon-wrapper">
                    <span class="stats-icon">💊</span>
                </div>
                <h5 class="stats-title">Total Obat</h5>
                <h2 class="stats-number">125</h2>
                <p class="stats-desc">Obat Tersedia di Stok</p>
                <div class="card-corner"></div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stats-card card-orange">
                <div class="card-glow"></div>
                <div class="icon-wrapper">
                    <span class="stats-icon">📦</span>
                </div>
                <h5 class="stats-title">Stok Hampir Habis</h5>
                <h2 class="stats-number">8</h2>
                <p class="stats-desc">Butuh Restock</p>
                <div class="card-corner"></div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stats-card card-green">
                <div class="card-glow"></div>
                <div class="icon-wrapper">
                    <span class="stats-icon">💰</span>
                </div>
                <h5 class="stats-title">Penjualan Bulan Ini</h5>
                <h2 class="stats-number">Rp 12.3JT</h2>
                <p class="stats-desc">Transaksi Sukses</p>
                <div class="card-corner"></div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stats-card card-blue">
                <div class="card-glow"></div>
                <div class="icon-wrapper">
                    <span class="stats-icon">👨‍⚕️</span>
                </div>
                <h5 class="stats-title">Jumlah Supplier</h5>
                <h2 class="stats-number">5</h2>
                <p class="stats-desc">Partner Aktif</p>
                <div class="card-corner"></div>
            </div>
        </div>
    </div>

    <div class="activity-section">
        <div class="section-header">
            <h4 class="section-title">
                Aktivitas Terbaru
            </h4>
        </div>
        
        <div class="activity-list">
            <div class="activity-item success">
                <div class="activity-icon">✅</div>
                <div class="activity-content">
                    <p class="activity-text">Paracetamol ditambahkan ke stok</p>
                    <span class="activity-time">5 menit lalu</span>
                </div>
            </div>
            
            <div class="activity-item success">
                <div class="activity-icon">✅</div>
                <div class="activity-content">
                    <p class="activity-text">OBH Combi restock 50 botol</p>
                    <span class="activity-time">2 jam lalu</span>
                </div>
            </div>
            
            <div class="activity-item success">
                <div class="activity-icon">✅</div>
                <div class="activity-content">
                    <p class="activity-text">Penjualan Sanmol Sirup (Rp 7.000) berhasil</p>
                    <span class="activity-time">3 jam lalu</span>
                </div>
            </div>
            
            <div class="activity-item warning">
                <div class="activity-icon">⚠️</div>
                <div class="activity-content">
                    <p class="activity-text">Amoxicillin sisa stok hanya 2!</p>
                    <span class="activity-time">Perlu perhatian</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection