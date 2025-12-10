@extends('layouts.admin')

@section('title', 'Seller — Forgot Password')
@section('container-class', 'full-screen')

@section('content')
<style>
    nav.navbar, footer { display:none !important; }
    html, body { height: 100%; margin:0; padding:0; overflow: hidden; font-family: 'Poppins', sans-serif; }

    /* seller theme colors to match loginbg1.jpg */
    :root{
        --accent-a: rgba(6,46,63,0.96);
        --accent-b: rgba(166,138,74,0.95);
        --glass-bg: rgba(250,252,253,0.96);
        --glass-border: rgba(6,46,63,0.06);
        --muted: #6b7780;
    }

    /* background tuned to the seller login artwork */
    body { background: linear-gradient(160deg, rgba(6,36,46,0.64), rgba(13,48,58,0.28)); background-size: cover; }

    .login-wrapper { height: 100vh; width:100%; display:flex; justify-content:center; align-items:center }

    .glass-box { background: var(--glass-bg); border-radius: 12px; padding: 32px; box-shadow: 0 18px 46px rgba(3,18,28,0.18); width:420px; animation: fadeIn 0.6s ease; border:1px solid var(--glass-border); backdrop-filter: blur(6px) }
    @keyframes fadeIn { from { opacity:0; transform: translateY(12px); } to { opacity:1; transform: translateY(0); } }

    .glass-box h4 { color: var(--accent-a); text-align:center; margin-bottom: 6px; font-weight:700 }
    .glass-box p.description { color: var(--muted); text-align:center; margin-bottom:18px; font-size:14px }

    label { color: var(--accent-a); font-weight:700 }
    .form-control { background: rgba(255,255,255,1); border:1px solid rgba(0,0,0,0.04); border-radius:8px; padding:10px 12px }

    .btn-login { background: linear-gradient(180deg,var(--accent-a) 0%, rgba(6,36,46,0.96) 100%); color:white; font-weight:700; border-radius:8px; padding:10px 14px; border:none; cursor:pointer; box-shadow: 0 10px 26px rgba(3,18,28,0.14); transition: transform .12s ease }
    .btn-login:hover { transform: translateY(-2px) }
    .btn-login:focus, .btn-login:active { border:1px solid var(--accent-b) }

    .brand-logo { position:absolute; top:22px; left:34px; font-size:22px; font-weight:700; color:var(--accent-b) }

    .form-actions { display:flex; justify-content:space-between; gap:10px; align-items:center; margin-top:8px }
    .back-login { color: var(--accent-a); text-decoration:underline; font-weight:700 }

    @media (max-width:640px) { .glass-box { width:94%; padding:22px } .brand-logo { left:18px } }
</style>

<div class="brand-logo">Medi-Ecom</div>

<div class="login-wrapper">
    <div class="glass-box">
        <h4>Reset your password</h4>
        <p class="description">Enter the email registered to your seller account. We’ll send a link to reset your password.</p>

        <form method="POST" action="{{ route('seller.forgot.post') }}">
            @csrf
            <div class="mb-3">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" required class="form-control" placeholder="you@example.com">
            </div>

            <div class="form-actions">
                <a href="{{ route('seller.login') }}" class="back-login">Back to login</a>
                <button type="submit" class="btn-login">Send Reset Link</button>
            </div>

            @if(session('status'))
                <div class="alert alert-success text-center mt-3">{{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger text-center mt-3">{{ session('error') }}</div>
            @endif
        </form>
    </div>
</div>

@endsection
