@extends('layouts.admin')

@section('title', 'Buyer Registration')
@section('container-class', 'full-screen')

@section('content')
<style>
	/* align buyer registration layout with seller registration styles (layout + visual design) */
	html, body { height:100%; margin:0; padding:0; font-family: 'Poppins', sans-serif; }
	nav.navbar, footer { display:none !important; }

	:root{ --accent-a: rgba(6,46,63,0.96); --accent-b: rgba(57,136,115,0.95); }

	body { background: linear-gradient(135deg, rgba(5,11,24,0.6), rgba(9,43,46,0.38)); }
	.page-frame { width:100%; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:0; box-sizing:border-box }
	.outer-card { width:100%; max-width:100%; display:flex; gap:0; align-items:stretch; justify-content:flex-start; }

	/* Left artwork column — identical structure to seller register layout */
	.left-visual { flex: 0 0 60%; background: transparent; border-radius:0; padding:0; display:block; position:relative; overflow:hidden; height:100vh; box-sizing:border-box }
	.left-visual::after { content:''; position:absolute; inset:0; background: linear-gradient(110deg, rgba(6,46,63,0.55) 0%, rgba(10,30,40,0.25) 55%, rgba(57,136,115,0.06) 100%); mix-blend-mode:multiply; pointer-events:none }
	.left-visual .art { position:absolute; inset:0; z-index:1; }
	.left-visual .art img.login-art { width:100%; height:100%; object-fit:cover; object-position: left center; display:block; border-radius:0; image-rendering:auto; -webkit-transform: translateZ(0); transform: translateZ(0); -webkit-backface-visibility: hidden; backface-visibility: hidden; }
	.left-visual .back-home { position:absolute; top:22px; left:22px; z-index:2; display:inline-flex; align-items:center; gap:6px; padding:10px 16px; border-radius:999px; text-decoration:none; color:#fff; background: rgba(6,46,63,0.96); border:none; font-weight:600; font-size:14px; transition:all 0.2s ease; }
	.left-visual .art img.login-art.tuned { filter: url(#sharpen) contrast(1.06) saturate(1.08) brightness(0.98); }

	/* Right form column - scrollable like seller page */
	.glass { flex: 0 0 40%; width:40%; height:100vh; background: #fbfcfd; color:var(--accent-a); border-radius:0 14px 14px 0; box-shadow: 0 18px 50px rgba(4,20,28,0.18); padding: 46px 44px; display:flex; flex-direction:column; gap:18px; align-self:stretch; margin:0; border-left:1px solid rgba(0,0,0,0.06); overflow-y:auto; }
	.glass h1 { margin:0; font-size:34px; color:var(--accent-a); text-align:center; font-weight:900 }
	.glass p.lead { margin:0; color:#6b7780; text-align:center; font-size:14px }

	.register-container { width:100%; max-width:700px; padding:0; border-radius:0; background: transparent; }

	.title { text-align:center; color:var(--accent-a); margin-bottom:12px; font-weight:700; font-size:22px; }
	.section-title { color:var(--accent-b); font-size:16px; margin-bottom:8px; font-weight:700; border-left: 3px solid var(--accent-b); padding-left:10px; }
	.input-field { margin:12px 0 }
	.input-field label { display:block; color:var(--accent-a); margin-bottom:6px; font-weight:700; font-size:13px; }
	.input-field input, .input-field select, .input-field textarea { width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(0,0,0,0.06); background:transparent; font-family:inherit; font-size:14px; }

	.btn-container { display:flex; justify-content:center; gap:10px; margin-top:20px; margin-bottom:20px; }
	.btn { padding:12px 24px; border-radius:8px; border:none; background: rgba(6,46,63,0.96); color:white; font-weight:600; cursor:pointer; transition:all 0.2s ease; width:100%; }
	.btn:hover { opacity:0.9 }

	.footer-row { display:flex; justify-content:center; align-items:center; margin-top:12px; margin-bottom:20px; color:#6b7780; font-size:14px; gap:4px; }
	.footer-row a { color:#399073; font-weight:700; text-decoration:none; }

	.back-home-mobile { display:none }
	@media (max-width:1000px){ .outer-card{flex-direction:column; align-items:center} .left-visual{display:none} .glass{width:100%; height:auto; border-radius:12px; padding:36px; overflow-y:visible;} .left-visual .back-home { display:none } .back-home-mobile { display:inline-flex; position:fixed; top:16px; left:14px; z-index:60; gap:8px; align-items:center; padding:8px 12px; border-radius:999px; text-decoration:none; color:#ffffff; background: rgba(6,46,63,0.96); border:none; font-weight:600; font-size:14px; } .back-home-mobile svg { width:14px; height:14px; fill: currentColor; }
	}
</style>

<div class="page-frame">
	<!-- inline sharpen filter used on login page: improves display for scaled/artwork like cus_login.PNG -->
	<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute;opacity:0;pointer-events:none">
		<filter id="sharpen">
			<feConvolveMatrix order="3" kernelMatrix="0 -1 0 -1 5 -1 0 -1 0" divisor="1" />
		</filter>
	</svg>
	<div class="outer-card">
		<div class="left-visual" aria-hidden="true">
			<a href="{{ route('buyer.login') }}" class="back-home" aria-label="Back to login">
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="width:16px;height:16px;"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z" fill="currentColor"></path></svg>
				<span>Back to login</span>
			</a>

			<div class="art" aria-hidden="true">
				<!-- use same tuned image style as login page: sharpen + color/contrast tuning -->
				<img src="{{ asset('images/cus_login.PNG') }}" alt="Artwork" class="login-art tuned" />
			</div>

			<!-- mobile-friendly back (visible when left-visual hides) -->
			<a href="{{ route('buyer.login') }}" class="back-home-mobile" aria-label="Back to login">
				&larr; Login
			</a>
		</div>

		<main class="glass" role="main" aria-labelledby="register-title">
			<h1 id="register-title">Create your buyer account</h1>

			<div class="register-container">
				<h2 class="title">Buyer Registration</h2>

				<form id="multiStepForm" method="POST" action="{{ url('/buyer/register') }}" enctype="multipart/form-data">
					@csrf

					<div class="step-indicator">
						<div class="step active"></div>
						<div class="step"></div>
						<div class="step"></div>
						<div class="step"></div>
					</div>

					<!-- Step 1: Personal Info -->
					<div class="form-step active">
						<div class="section-title">Personal Information</div>
						<div class="input-field"><label for="full_name">Full Name</label><input id="full_name" name="full_name" type="text" required></div>
						<div class="input-field"><label for="gender">Gender</label>
							<select id="gender" name="gender" required>
								<option value="" disabled selected hidden>Select Gender</option>
								<option>Male</option>
								<option>Female</option>
								<option>Other</option>
							</select>
						</div>
						<div class="input-field"><label for="dob">Date of Birth</label><input id="dob" name="dob" type="date" required></div>
						<div class="input-field"><label for="cnic">CNIC</label><input id="cnic" name="cnic" type="text"></div>
						<div class="input-field"><label for="photo">Profile Photo (Optional)</label><input id="photo" name="photo" type="file" accept="image/*"></div>
					</div>

					<!-- Step 2: Contact -->
					<div class="form-step">
						<div class="section-title">Contact Information</div>
						<div class="input-field"><label for="email">Email Address</label><input id="email" name="email" type="email" required></div>
						<div class="input-field"><label for="phone">Phone Number</label><input id="phone" name="phone" type="tel" required></div>
						<div class="input-field"><label for="address">Residential Address</label><input id="address" name="address" type="text"></div>
						<div class="input-field"><label for="city">City</label><input id="city" name="city" type="text"></div>
						<div class="input-field"><label for="postal">Postal Code</label><input id="postal" name="postal" type="text"></div>
					</div>

					<!-- Step 3: Medical -->
					<div class="form-step">
						<div class="section-title">Medical Information (Optional)</div>
						<div class="input-field"><label for="allergies">Allergies (if any)</label><textarea id="allergies" name="allergies" rows="2"></textarea></div>
						<div class="input-field"><label for="conditions">Existing Conditions</label><textarea id="conditions" name="conditions" rows="2"></textarea></div>
						<div class="input-field"><label for="prescriptions">Prescription Archive</label><input id="prescriptions" name="prescriptions" type="file" accept=".pdf,.jpg,.png"></div>
					</div>

					<!-- Step 4: Credentials -->
					<div class="form-step">
						<div class="section-title">Login Credentials</div>
						<div class="input-field"><label for="username">Email / Username</label><input id="username" name="username" type="text" required></div>
						<div class="input-field"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
						<div class="input-field"><label>Role</label><input type="text" value="Buyer" readonly></div>
					</div>

					<div class="btn-container">
						<button type="button" class="btn" id="prevBtn" style="display:none">Back</button>
						<button type="button" class="btn" id="nextBtn">Next</button>
					</div>

					<div class="divider" style="margin-top:12px">OR</div>

					<div style="text-align:center;margin-top:12px;font-size:14px;color:#6b7780">Already have an account? <a href="{{ route('buyer.login') }}" style="color:var(--accent-b);font-weight:700">Login</a></div>
				</form>
			</div>

		</main>
	</div>
</div>

<script>
	(function(){
		const steps = Array.from(document.querySelectorAll('.form-step'));
		const nextBtn = document.getElementById('nextBtn');
		const prevBtn = document.getElementById('prevBtn');
		const indicators = Array.from(document.querySelectorAll('.step'));
		let current = 0;

		function showStep(n){
			steps.forEach((s,i)=> s.classList.toggle('active', i===n) );
			indicators.forEach((d,i)=> d.classList.toggle('active', i===n));
			prevBtn.style.display = n===0 ? 'none' : 'inline-block';
			nextBtn.textContent = n === steps.length - 1 ? 'Submit' : 'Next';
		}

		nextBtn.addEventListener('click', ()=>{
			if(current < steps.length - 1){ current++; showStep(current); }
			else { document.querySelector('form#multiStepForm').submit(); }
		});
		prevBtn.addEventListener('click', ()=>{ if(current>0){ current--; showStep(current); } });

		showStep(current);
	})();
</script>

@endsection

