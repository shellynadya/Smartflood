@extends('layouts.main')

@section('title', 'Login - SmartFlood')

@push('styles')
<style>
    .auth-container {
        max-width: 400px;
        margin: 0 auto;
    }
    
    .auth-card {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 40px;
    }
    
    .auth-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 32px;
        text-align: center;
    }
    
    .form-control {
        border: 1px solid #e2e8f0;
        padding: 12px 16px;
        font-size: 0.95rem;
    }
    
    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    
    .btn-primary {
        background: #2563eb;
        border: 1px solid #2563eb;
        padding: 12px 24px;
        font-weight: 500;
        width: 100%;
    }
    
    .btn-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
    }
    
    .auth-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
    }
    
    .auth-link:hover {
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-title">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </h2>
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0" style="padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </div>
        </form>
        
        <div class="text-center" style="color: #64748b; font-size: 0.9rem;">
            <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}" class="auth-link">Daftar disini</a></p>
        </div>
    </div>
</div>
@endsection
