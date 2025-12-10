@extends('layouts.admin')

@section('title', 'Buyer Login')
@section('container-class', 'full-screen')

@section('content')
<style>
	/* Full screen background and central glass card inspired by the provided image */
	nav.navbar, footer { display:none !important; }
	html, body { height:100%; margin:0; padding:0; font-family: 'Poppins', sans-serif; }

	/* color variables — tuned to harmonize with the left artwork */
	:root{
		/* more formal navy + muted gold palette */
		--accent-a: rgba(8,37,63,0.96);   /* deep navy */
		--accent-b: rgba(166,138,74,0.95); /* muted gold */
		--accent-a-soft: rgba(8,37,63,0.25);
		--accent-b-soft: rgba(166,138,74,0.14);
		--glass-bg: rgba(249,250,252,0.96); /* slightly off-white */
		--glass-border: rgba(8,37,63,0.08);
		--text-dark: #0b2a33; /* near-black slate */
		--muted: #6b7780; /* subdued grey */
	}

	/* subtle page background that complements the artwork */
	body { background: linear-gradient(135deg, rgba(5,11,24,0.6), rgba(9,43,46,0.38)); background-size: cover; }

	.page-frame { width:100%; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:0; box-sizing:border-box }

	/* make layout edge-to-edge for the left image to sit flush */
	/* stretch both columns so they fill the viewport height and the right box can take the whole right side */
	.outer-card { width:100%; max-width:100%; display:flex; gap:0; align-items:stretch; justify-content:flex-start; }

	/* make the left column a full-image panel so the artwork fills that side */
	/* left visual uses most of the width and stretches fully (outer + inner) */
	.left-visual { flex: 0 0 60%; background: transparent; border-radius:0; padding:0; display:block; position:relative; overflow:hidden; height:100vh; }
	/* artistic glow + color overlay to pull colour palette from the image */
	.left-visual::before { content:''; position:absolute; inset:0; background: radial-gradient(circle at 20% 10%, rgba(255,255,255,0.03), transparent 12%), radial-gradient(circle at 80% 70%, rgba(255,255,255,0.02), transparent 12%); pointer-events:none }
	/* soften the artwork and give it a more formal tone using a multiply overlay */
	.left-visual::after { content:''; position:absolute; inset:0; background: linear-gradient(110deg, rgba(8,37,63,0.55) 0%, rgba(10,30,40,0.25) 55%, rgba(166,138,74,0.06) 100%); mix-blend-mode:multiply; pointer-events:none }
	.left-visual .art { width:100%; height:100%; display:block; }
	/* mobile back button is hidden by default and becomes visible on smaller screens */
	.back-home-mobile { display:none }
	/* back-to-home: button overlay on the left artwork */
	/* desktop back button: navy fill and gold accent for a formal look */
	.left-visual .back-home { position:absolute; top:22px; left:22px; z-index:22; display:inline-flex; align-items:center; gap:8px; padding:8px 12px; border-radius:999px; cursor:pointer; text-decoration:none; color: #fff; background: linear-gradient(180deg, rgba(8,37,63,0.98), rgba(8,28,48,0.92)); border:1px solid rgba(166,138,74,0.14); font-weight:700; backdrop-filter: blur(4px); box-shadow: 0 10px 26px rgba(4,20,28,0.36); }
	.left-visual .back-home svg { width:14px; height:14px; display:inline-block; fill: var(--accent-b); filter: drop-shadow(0 3px 6px rgba(0,0,0,0.25)); }
	/* Improve perceived image quality: sharpen + tuned color + high-DPI scaling hints */
	.left-visual .art img.login-art { width:100%; height:100%; object-fit:cover; display:block; border-radius:0; image-rendering:auto; -webkit-transform: translateZ(0); transform: translateZ(0); -webkit-backface-visibility: hidden; backface-visibility: hidden; }
	/* subtle tuning to increase clarity on scaled images */
	.left-visual .art img.login-art.tuned { filter: url(#sharpen) contrast(1.06) saturate(1.08) brightness(0.98); }

	/* right column (form) — fill the whole right side vertically and visually (full-height) */
	.glass { flex: 0 0 40%; width:40%; max-width:none; height:100vh; background: var(--glass-bg); border-radius:0 14px 14px 0; box-shadow: 0 18px 50px rgba(4,20,28,0.18); padding: 56px 48px; display:flex; flex-direction:column; gap:18px; align-self:stretch; margin:0; border-left:1px solid var(--glass-border); backdrop-filter: blur(6px); justify-content:center; }
	/* make heading more prominent */
	.glass h1 { margin:0; font-size:34px; color:var(--text-dark); text-align:center; letter-spacing:0.4px; font-weight:900; line-height:1.02 }
	.glass p.lead { margin:0; color:var(--muted); text-align:center; font-size:14px }

	.form-row { display:flex; flex-direction:column; gap:10px; margin-top:6px }
	.form-row label { font-weight:700; color:var(--text-dark); font-size:13px }
	.form-row input { padding:12px 14px; border-radius:10px; border:1px solid rgba(0,0,0,0.06); font-size:14px }

	/* Registration / multi-step styles */
	.register-container { width:100%; max-width: 680px; margin: 0 auto; color: var(--text-dark); }
	.step-indicator { display:flex; justify-content:center; gap:8px; margin-bottom:12px }
	.step { width:10px; height:10px; border-radius:50%; background:#ddd }
	.step.active { background:var(--accent-b); box-shadow:0 0 8px rgba(212,160,66,0.25) }
	.form-step { display:none }
	.form-step.active { display:block }
	.input-field { margin:10px 0 }
	.input-field label{ display:block; color:var(--accent-a); margin-bottom:6px; font-weight:700; }
	.input-field input, .input-field select, .input-field textarea{ width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(0,0,0,0.06); background:transparent }
	.btn { padding:10px 18px; border-radius:18px; border:none; background: linear-gradient(90deg,var(--accent-a), var(--accent-b)); color:white; font-weight:700; cursor:pointer }


	/* formal primary button: navy base, subtle gold accent on focus/hover */
	.btn-primary { background: linear-gradient(180deg,var(--accent-a) 0%, rgba(8,28,48,0.96) 100%); color:#fff; border:none; padding:12px 18px; border-radius:8px; font-weight:800; cursor:pointer; box-shadow: 0 12px 28px rgba(3,18,28,0.28); transition:transform .14s ease, box-shadow .14s ease, border-color .14s ease }
	.btn-primary:hover { transform:translateY(-2px); box-shadow: 0 22px 36px rgba(3,18,28,0.26); outline: none }
	.btn-primary:active, .btn-primary:focus { border: 1px solid rgba(166,138,74,0.85) }

	.divider { display:flex; align-items:center; gap:12px; color:var(--muted); font-size:13px }
	.divider::before, .divider::after { content:''; height:1px; background: rgba(0,0,0,0.06); flex:1 }

	.social-btn { border-radius:10px; border:1px solid rgba(0,0,0,0.06); padding:10px; display:flex; align-items:center; gap:10px; justify-content:center; background:#fff; cursor:pointer; transition:transform .12s ease }
	.social-btn:hover { transform:translateY(-2px) }

	.footer-row { display:flex; justify-content:space-between; align-items:center; margin-top:6px; color:var(--muted) }

	/* link colours that complement the artwork */
	.footer-row a { color: var(--accent-b); font-weight:700; text-decoration: none }
	.footer-row a:hover { text-decoration: underline }

	.sample-login-btn { position:fixed; top:16px; right:16px; z-index:100; padding:8px 14px; font-size:12px; border-radius:6px; text-decoration:none; background: linear-gradient(180deg,var(--accent-a) 0%, rgba(8,28,48,0.96) 100%); color:#fff; font-weight:700; cursor:pointer; box-shadow: 0 8px 20px rgba(3,18,28,0.15); transition:transform .14s ease, box-shadow .14s ease; display:inline-flex; align-items:center; gap:4px }
	.sample-login-btn:hover { transform:translateY(-2px); box-shadow: 0 10px 25px rgba(3,18,28,0.2) }

	/* Responsive adjustments */
	@media (max-width:1000px) { .outer-card { flex-direction:column; align-items:center } .glass { max-width:680px; width:100%; margin:0 } .left-visual { display:none } body { padding:20px } 
		/* show mobile back button inside glass for smaller screens */
		.left-visual .back-home { display:none }
		.back-home-mobile { display:inline-flex; position:fixed; top:16px; left:14px; z-index:60; gap:8px; align-items:center; padding:8px 12px; border-radius:999px; text-decoration:none; color:#ffffff; background: linear-gradient(180deg, rgba(8,37,63,0.98), rgba(8,28,48,0.92)); border:1px solid rgba(166,138,74,0.14); font-weight:700; box-shadow:0 10px 30px rgba(1,19,25,0.12) }
		.back-home-mobile svg { width:14px; height:14px; fill: var(--accent-b); }
		.glass h1 { font-size:28px }
	}
</style>

<div class="page-frame">
	<!-- Sample Login Button - Top Right Corner -->
	<a href="{{ route('buyer.dashboard') }}" class="sample-login-btn" aria-label="Quick sample login">⚡ Demo Login</a>

	<!-- inline svg sharpen filter (small, safe, improves display on blurry/resized images) -->
	<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute;opacity:0;pointer-events:none">
		<filter id="sharpen">
			<!-- small convolution matrix to sharpen image -->
			<feConvolveMatrix order="3" kernelMatrix="0 -1 0 -1 5 -1 0 -1 0" divisor="1" />
		</filter>
	</svg>
	<div class="outer-card">
		<div class="left-visual" aria-hidden="true">
			<!-- desktop back-to-home overlay button -->
			<a href="{{ route('buyer.home') }}" class="back-home" aria-label="Back to home">
				<!-- small left arrow svg -->
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"></path></svg>
				<span>Back to home</span>
			</a>
			<div class="art">
				<!-- keep same image but apply 'tuned' class to use sharpen + adjustments -->
				<img src="{{ asset('images/cus_login.PNG') }}" alt="Login artwork" class="login-art tuned" />
			</div>
		</div>
		<!-- Registration UI has been moved to a dedicated page; removal of inline toggles keeps this login page focused -->

		<!-- mobile-friendly back (visible when left-visual hides) -->
		<a href="{{ route('buyer.home') }}" class="back-home-mobile" aria-label="Back to home">
			&larr; Home
		</a>

		<div class="glass" role="main" aria-labelledby="login-title">
			<h1 id="login-title">Welcome Back!</h1>
			<p class="lead">Sign in to continue to your buyer account.</p>

			<div id="loginPanel">
			<form method="POST" action="{{ url('/buyer/login') }}">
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
		</div>

		<div class="divider">OR</div>

		<div style="display:flex;gap:12px;flex-direction:column">
			<button class="social-btn"><img src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/icons/google.svg" alt="" style="width:18px;height:18px;opacity:0.8"> Continue with Google</button>
		</div>

		<div class="footer-row">
			<small>Don't have an account? <a href="{{ route('buyer.register') }}">Sign up</a></small>
			<small><a href="{{ route('buyer.forgot') }}">Forgot password?</a></small>
		</div>						<!-- Registration moved to resources/views/buyer/register.blade.php -->

		</div>
	</div>
</div>

@endsection

