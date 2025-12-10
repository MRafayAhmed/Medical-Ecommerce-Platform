@extends('layouts.admin')

@section('title', 'Seller Login')
@section('container-class', 'full-screen')

@section('content')
<style>
    /* mimic buyer login two-column layout. Image on left (loginbg1.jpg), form on right */
    nav.navbar, footer { display:none !important; }
    html, body { height:100%; margin:0; padding:0; font-family: 'Poppins', sans-serif; }

    :root{ 
        /* colors chosen to harmonize with loginbg1.jpg (adjustable) */
        --accent-a: rgba(6,46,63,0.96); /* deep teal/indigo */
        --accent-b: rgba(57,136,115,0.95); /* muted teal-green */
        --glass-bg: rgba(250,252,253,0.96);
        --glass-border: rgba(6,46,63,0.06);
        --muted: #6b7780;
    }

    .page-frame { width:100%; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:0; box-sizing:border-box }
    .outer-card { width:100%; max-width:100%; display:flex; gap:0; align-items:stretch; justify-content:flex-start; }

    .left-visual { flex: 0 0 60%; background: transparent; border-radius:0; padding:0; display:block; position:relative; overflow:hidden; height:100vh; }
    .left-visual::before{ content:''; position:absolute; inset:0; background: radial-gradient(circle at 12% 10%, rgba(255,255,255,0.03), transparent 10%), radial-gradient(circle at 78% 72%, rgba(255,255,255,0.02), transparent 12%); pointer-events:none }
    .left-visual::after { content:''; position:absolute; inset:0; background: linear-gradient(110deg, rgba(6,46,63,0.5) 0%, rgba(18,40,50,0.18) 60%, rgba(57,136,115,0.06) 100%); mix-blend-mode:multiply; pointer-events:none }
    .left-visual .art { width:100%; height:100%; display:block; }
    .left-visual .art img { width:100%; height:100%; object-fit:cover; object-position:center; display:block; image-rendering:auto; -webkit-transform: translateZ(0); transform: translateZ(0); -webkit-backface-visibility: hidden; backface-visibility: hidden; }
    .left-visual .back-home { position:absolute; top:22px; left:22px; z-index:22; display:inline-flex; align-items:center; gap:6px; padding:10px 16px; border-radius:999px; cursor:pointer; text-decoration:none; color: #fff; background: rgba(20, 30, 40, 0.85); border:none; font-weight:600; font-size:14px; transition:all 0.2s ease; }
    .left-visual .art img.tuned { filter: url(#sharpen) contrast(1.04) saturate(1.05) brightness(0.98); }

    .glass { flex: 0 0 40%; width:40%; max-width:none; height:100vh; background: var(--glass-bg); border-radius:0 14px 14px 0; box-shadow: 0 18px 50px rgba(4,20,28,0.12); padding: 56px 48px; display:flex; flex-direction:column; gap:18px; align-self:stretch; margin:0; border-left:1px solid var(--glass-border); justify-content:center; }
    .glass h1 { margin:0; font-size:34px; color:var(--accent-a); text-align:center; letter-spacing:0.4px; font-weight:900; line-height:1.02 }
    .glass p.lead { margin:0; color:var(--muted); text-align:center; font-size:14px }

    .form-row { display:flex; flex-direction:column; gap:10px; margin-top:6px }
    .form-row label { font-weight:700; color:var(--accent-a); font-size:13px }
    .form-row input { padding:12px 14px; border-radius:10px; border:1px solid rgba(0,0,0,0.06); font-size:14px }

    .btn-primary { background: linear-gradient(180deg,var(--accent-a) 0%, rgba(8,28,48,0.96) 100%); color:#fff; border:none; padding:12px 18px; border-radius:8px; font-weight:800; cursor:pointer; box-shadow: 0 12px 28px rgba(3,18,28,0.18); transition:transform .14s ease, box-shadow .14s ease }

    .sample-login-btn { position:fixed; top:16px; right:16px; z-index:100; padding:8px 14px; font-size:12px; border-radius:6px; text-decoration:none; background: linear-gradient(180deg,var(--accent-a) 0%, rgba(8,28,48,0.96) 100%); color:#fff; font-weight:700; cursor:pointer; box-shadow: 0 8px 20px rgba(3,18,28,0.15); transition:transform .14s ease, box-shadow .14s ease; display:inline-flex; align-items:center; gap:4px }
    .sample-login-btn:hover { transform:translateY(-2px); box-shadow: 0 10px 25px rgba(3,18,28,0.2) }

    .divider { display:flex; align-items:center; gap:12px; color:var(--muted); font-size:13px }
    .divider::before, .divider::after { content:''; height:1px; background: rgba(0,0,0,0.06); flex:1 }

    @media (max-width:1000px) { .outer-card { flex-direction:column; align-items:center } .glass { max-width:680px; width:100%; margin:0 } .left-visual { display:none } body { padding:20px } 
        .left-visual .back-home { display:none }
        .back-home-mobile { display:inline-flex; position:fixed; top:16px; left:14px; z-index:60; gap:8px; align-items:center; padding:8px 12px; border-radius:999px; text-decoration:none; color:#ffffff; background: linear-gradient(180deg, rgba(6,46,63,0.98), rgba(8,36,46,0.92)); border:1px solid rgba(57,136,115,0.14); font-weight:700; box-shadow:0 10px 30px rgba(1,19,25,0.12) }
        .back-home-mobile svg { width:14px; height:14px; fill: var(--accent-b); }
        .glass h1 { font-size:28px }
    }
</style>

<div class="page-frame">
    <!-- inline sharpen filter (improves perceived clarity) -->
    <svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute;opacity:0;pointer-events:none">
        <filter id="sharpen">
            <feConvolveMatrix order="3" kernelMatrix="0 -1 0 -1 5 -1 0 -1 0" divisor="1" />
        </filter>
    </svg>

    <div class="outer-card">
        <div class="left-visual" aria-hidden="true">
            <a href="{{ route('seller.dashboard') }}" class="back-home" aria-label="Back to home">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="width:16px;height:16px;"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z" fill="currentColor"></path></svg>
                <span>Back to home</span>
            </a>

            <div class="art">
                <img src="{{ asset('images/cus_login.PNG') }}" alt="Seller artwork" class="tuned" />
            </div>

            <a href="{{ route('seller.dashboard') }}" class="back-home-mobile" aria-label="Back to home">&larr; Home</a>
        </div>

        <div class="glass" role="main" aria-labelledby="seller-login-title">
            <h1 id="seller-login-title">Welcome back, seller</h1>
            <p class="lead">Sign in to manage your store, products and orders.</p>

            <form method="POST" action="{{ route('seller.login.post') }}">
                @csrf
                <div class="form-row">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="email" />
                </div>

                <div class="form-row">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" />
                </div>

                <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
                    <button type="submit" class="btn-primary" aria-label="Sign in">SIGN IN</button>
                </div>
            </form>

            <div class="divider">OR</div>

            <div style="display:flex;gap:12px;flex-direction:column">
                <button class="btn" style="border-radius:10px;border:1px solid rgba(0,0,0,0.06);padding:10px;display:flex;align-items:center;gap:10px;justify-content:center;background:#fff;color:var(--accent-a);cursor:pointer"> <img src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/icons/google.svg" alt="" style="width:18px;height:18px;opacity:0.8"> Continue with Google</button>
            </div>

            <div class="footer-row" style="margin-top:12px;color:var(--muted);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
                <small>Don't have an account? <a href="{{ route('seller.register') }}" style="color:#a68a4a;font-weight:700;text-decoration:none">Sign up</a></small>
                <small><a href="{{ route('seller.forgot') }}" style="color:#a68a4a;font-weight:600;text-decoration:none">Forgot password?</a></small>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('seller.dashboard') }}" class="sample-login-btn" aria-label="Quick sample login">⚡ Demo Login</a>

@endsection
