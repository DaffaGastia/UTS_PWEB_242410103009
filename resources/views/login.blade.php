@extends('layouts.auth')
@section('title', 'Login')
@section('content')
<div class="login-container">
    <div class="login-card">
        <h4 class="login-title">Login Admin</h4>
        
        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" 
                alt="Admin Icon" 
                class="login-icon">

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/login" class="login-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" 
                        name="username" 
                        class="form-control" 
                        placeholder="Masukkan username"
                        required 
                        autocomplete="username">
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password">
            </div>
            
            <button type="submit" class="login-btn">
                Masuk
            </button>
        </form>

        <p class="login-footer">
            © 2025 Apotek PUBG — Daffa Prabaswara (3009)
        </p>
    </div>
</div>
@endsection