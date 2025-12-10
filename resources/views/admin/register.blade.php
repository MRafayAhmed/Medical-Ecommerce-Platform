@extends('layouts.admin')

@section('title', 'Admin Registration')

@section('content')
<style>
    html, body {
        height: 100%;
        width: 100%;
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: url("{{ asset('images/loginbg4.jpg') }}") no-repeat center center fixed;
        background-size: cover;
    }

    nav.navbar {
        display: none;
    }

    .register-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .glass-box {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        border-radius: 15px;
        padding: 40px;
        width: 450px;
        color: #fff;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    }

    .glass-box h4 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .form-control {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 8px;
    }

    label {
        font-weight: 500;
    }

    .btn-register {
        background-color: #007bff;
        color: #fff;
        font-weight: 500;
        border-radius: 8px;
        transition: 0.3s;
    }

    .btn-register:hover {
        background-color: #0056b3;
        transform: scale(1.03);
    }

    .login-link {
        text-align: center;
        margin-top: 15px;
    }

    .login-link a {
        color: #fff;
        text-decoration: underline;
    }

    .alert {
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 14px;
    }

    .brand-logo {
        position: absolute;
        top: 25px;
        left: 40px;
        font-size: 26px;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: 1px;
    }
</style>

<div class="brand-logo">Medi-Ecom</div>

<div class="register-container">
    <div class="glass-box">
        <h4>Admin Registration</h4>

        {{-- ✅ Success & Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.register.post') }}">
            @csrf

            {{-- 🧾 Basic Info --}}
            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required>
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>

            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label>Phone Number (Optional)</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>

            {{-- 🔐 Authentication --}}
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            {{-- 🏢 Role & Department --}}
            <div class="mb-3">
                <label>Admin Role / Level</label>
                <select name="role" class="form-control" required>
                    <option value="">Select Role</option>
                    <option value="Super Admin" {{ old('role') == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="Moderator" {{ old('role') == 'Moderator' ? 'selected' : '' }}>Moderator</option>
                    <option value="Content Admin" {{ old('role') == 'Content Admin' ? 'selected' : '' }}>Content Admin</option>
                    <option value="Support Admin" {{ old('role') == 'Support Admin' ? 'selected' : '' }}>Support Admin</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Department / Team</label>
                <input type="text" name="department" class="form-control" value="{{ old('department') }}">
            </div>

            <div class="mb-3">
                <label>Branch / Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location') }}">
            </div>

            {{-- 💾 Submit --}}
            <div class="d-grid">
                <button type="submit" class="btn btn-register">Register</button>
            </div>
        </form>

        <div class="login-link">
            <p>Already have an account? <a href="{{ route('admin.login') }}">Login</a></p>
        </div>
    </div>
</div>
@endsection
