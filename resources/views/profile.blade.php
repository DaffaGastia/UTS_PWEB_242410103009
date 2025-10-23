@extends('layouts.app')
@section('title', 'Profil Admin')
@section('content')
<div class="profile-container">
    <div class="profile-card">
        <div class="profile-content">
            <div class="profile-avatar-wrapper">
                <div class="profile-avatar-glow"></div>
                <img src="https://cdn-icons-png.flaticon.com/512/1946/1946429.png" 
                        alt="Admin Avatar" 
                        class="profile-avatar">
            </div>
            
            <h4 class="profile-name">{{ $username }}</h4>
            <p class="profile-role">Admin Apotek PUBG</p>
            <span class="profile-badge">✓ Verified Admin</span>

            <div class="profile-info">
                <div class="profile-info-item">
                    <span class="profile-info-icon">📧</span>
                    <span class="profile-info-value">{{ strtolower($username) }}@kimiapubg.com</span>
                </div>
                <div class="profile-info-item">
                    <span class="profile-info-icon">🏢</span>
                    <span class="profile-info-value">Apotek PUBG</span>
                </div>
                <div class="profile-info-item">
                    <span class="profile-info-icon">📍</span>
                    <span class="profile-info-value">Jember, East Java</span>
                </div>
            </div>

            <div class="profile-stats">
                <div class="profile-stat">
                    <div class="profile-stat-value">5</div>
                    <div class="profile-stat-label">Total Obat</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value">3</div>
                    <div class="profile-stat-label">Transaksi</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value">2</div>
                    <div class="profile-stat-label">Supplier</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection