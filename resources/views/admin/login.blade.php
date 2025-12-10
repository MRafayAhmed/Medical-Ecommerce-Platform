@extends('layouts.admin')

@section('title', 'Admin Login')

{{-- Override container --}}
@section('container-class', 'full-screen')

@section('content')
<style>
    nav.navbar, footer {
        display: none !important;
    }

    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: url("{{ asset('images/loginbg4.jpg') }}") no-repeat center center fixed;
        background-size: cover;
    }

    /* ✅ Full-screen center alignment */
    .login-wrapper {
        height: 100vh;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .glass-box {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        width: 380px;
        animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .glass-box h4 {
        color: #fff;
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
    }

    label {
        color: #fff;
        font-weight: 500;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 8px;
    }

    .btn-login {
        background-color: #007bff;
        color: white;
        font-weight: 500;
        border-radius: 8px;
        transition: 0.3s;
    }

    .btn-login:hover {
        background-color: #0056b3;
        transform: scale(1.03);
    }

    .register-link {
        text-align: center;
        margin-top: 15px;
    }

    .register-link a {
        color: #fff;
        text-decoration: underline;
    }

    .brand-logo {
        position: absolute;
        top: 25px;
        left: 40px;
        font-size: 26px;
        font-weight: 700;
        color: #ffffff;
    }

    .form-check label {
        color: #fff;
        margin-left: 5px;
    }

    .forgot-password {
        text-align: right;
        margin-top: 8px;
    }

    .forgot-password a {
        color: #fff;
        font-size: 14px;
        text-decoration: underline;
    }

    .sample-login-btn { position:fixed; top:16px; right:16px; z-index:100; padding:8px 14px; font-size:12px; border-radius:6px; text-decoration:none; background: linear-gradient(180deg, #007bff 0%, #0056b3 100%); color:#fff; font-weight:700; cursor:pointer; box-shadow: 0 8px 20px rgba(0,91,179,0.25); transition:transform .14s ease, box-shadow .14s ease; display:inline-flex; align-items:center; gap:4px }
    .sample-login-btn:hover { transform:translateY(-2px); box-shadow: 0 10px 25px rgba(0,91,179,0.35) }
</style>

<div class="brand-logo">Medi-Ecom</div>

<!-- Sample Login Button - Top Right Corner -->
<a href="{{ route('admin.dashboard') }}" class="sample-login-btn" aria-label="Quick sample login">⚡ Demo Login</a>

<div class="login-wrapper">
    <div class="glass-box">
        <h4>Admin Login</h4>

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-2">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label for="remember" class="form-check-label">Remember Me</label>
                </div>
                <div class="forgot-password">
                    <a href="{{ route('admin.forgot') }}">Forgot Password?</a>
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-danger text-center">{{ session('error') }}</div>
            @endif

            <div class="d-grid">
                <button type="submit" class="btn btn-login">Login</button>
            </div>
        </form>

        <div class="divider-or" style="display:flex;align-items:center;gap:10px;margin:15px 0;color:#6b7780;font-size:13px">
            <div style="flex:1;height:1px;background:rgba(0,0,0,0.1)"></div>
            <span>OR</span>
            <div style="flex:1;height:1px;background:rgba(0,0,0,0.1)"></div>
        </div>

        <div class="register-link">
            <p>Don't have an account? <a href="{{ route('admin.register') }}">Register</a></p>
        </div>
    </div>
</div>
 
 
@endsection
   