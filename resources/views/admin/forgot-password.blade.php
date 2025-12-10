@extends('layouts.admin')

@section('title', 'Forgot Password')

{{-- Keep full-screen container like the login page --}}
@section('container-class', 'full-screen')

@section('content')
<style>
	nav.navbar, footer { display:none !important; }
	html, body { height: 100%; margin:0; padding:0; overflow: hidden; font-family: 'Poppins', sans-serif; }
	body { background: url("{{ asset('images/loginbg4.jpg') }}") no-repeat center center fixed; background-size: cover; }

	.login-wrapper { height: 100vh; width:100%; display:flex; justify-content:center; align-items:center }

	.glass-box { background: rgba(255,255,255,0.12); backdrop-filter: blur(12px); border-radius: 15px; padding: 36px; box-shadow: 0 8px 32px rgba(0,0,0,0.28); width:380px; animation: fadeIn 0.6s ease; }
	@keyframes fadeIn { from { opacity:0; transform: translateY(12px); } to { opacity:1; transform: translateY(0); } }

	.glass-box h4 { color: #fff; text-align:center; margin-bottom: 10px; font-weight:700 }
	.glass-box p.description { color: rgba(255,255,255,0.9); text-align:center; margin-bottom:18px; font-size:13.5px }

	label { color: #fff; font-weight:600 }
	.form-control { background: rgba(255,255,255,0.92); border:none; border-radius:8px }

	.btn-login { background-color: #007bff; color:#fff; font-weight:600; border-radius:8px; transition: 0.2s }
	.btn-login:hover { background-color:#0056b3; transform: translateY(-2px) }

	.brand-logo { position:absolute; top:22px; left:34px; font-size:24px; font-weight:700; color:#fff }

	.form-actions { display:flex; justify-content:space-between; gap:10px; align-items:center }
	.back-login { color: #fff; opacity:0.9; text-decoration:underline }
</style>

<div class="brand-logo">Medi-Ecom</div>

<div class="login-wrapper">
	<div class="glass-box">
		<h4>Forgot Password</h4>
		<p class="description">Enter your account email and we'll send you a link to reset your password.</p>

		<form method="POST" action="{{ route('admin.forgot.post') }}">
			@csrf
			<div class="mb-3">
				<label for="email">Email address</label>
				<input id="email" name="email" type="email" required class="form-control" placeholder="you@example.com">
			</div>

			<div class="mb-3 form-actions">
				<a href="{{ route('admin.login') }}" class="back-login">Back to login</a>
				<button type="submit" class="btn btn-login">Send Reset Link</button>
			</div>

			@if(session('status'))
				<div class="alert alert-success text-center mt-2">{{ session('status') }}</div>
			@endif

			@if(session('error'))
				<div class="alert alert-danger text-center mt-2">{{ session('error') }}</div>
			@endif
		</form>
	</div>
</div>

@endsection

