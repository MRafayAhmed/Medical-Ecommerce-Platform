@extends('layouts.admin')

@section('title', 'Seller Registration')
@section('container-class', 'full-screen')

@section('content')
<style>
	/* full-screen registration layout — matches buyer registration with two-column design */
	html, body { height:100%; margin:0; padding:0; font-family: 'Poppins', sans-serif; }
	nav.navbar, footer { display:none !important; }

	:root{ --accent-a: rgba(6,46,63,0.96); --accent-b: rgba(57,136,115,0.95); }

	body { background: linear-gradient(135deg, rgba(5,11,24,0.6), rgba(9,43,46,0.38)); }
	.page-frame { width:100%; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:0; box-sizing:border-box }
	.outer-card { width:100%; max-width:100%; display:flex; gap:0; align-items:stretch; justify-content:flex-start; }

	/* Left artwork column */
	.left-visual { flex: 0 0 60%; background: transparent; border-radius:0; padding:0; display:block; position:relative; overflow:hidden; height:100vh; box-sizing:border-box }
	.left-visual::after { content:''; position:absolute; inset:0; background: linear-gradient(110deg, rgba(6,46,63,0.55) 0%, rgba(10,30,40,0.25) 55%, rgba(57,136,115,0.06) 100%); mix-blend-mode:multiply; pointer-events:none }
	.left-visual .art { position:absolute; inset:0; z-index:1; }
	.left-visual .art img.login-art { width:100%; height:100%; object-fit:cover; object-position: left center; display:block; border-radius:0; image-rendering:auto; -webkit-transform: translateZ(0); transform: translateZ(0); -webkit-backface-visibility: hidden; backface-visibility: hidden; }
	.left-visual .back-home { position:absolute; top:22px; left:22px; z-index:2; display:inline-flex; align-items:center; gap:6px; padding:10px 16px; border-radius:999px; text-decoration:none; color:#fff; background: rgba(6,46,63,0.96); border:none; font-weight:600; font-size:14px; transition:all 0.2s ease; }
	.left-visual .art img.login-art.tuned { filter: url(#sharpen) contrast(1.06) saturate(1.08) brightness(0.98); }

	/* Right form column - scrollable */
	.glass { flex: 0 0 40%; width:40%; height:100vh; background: #fbfcfd; color:var(--accent-a); border-radius:0 14px 14px 0; box-shadow: 0 18px 50px rgba(4,20,28,0.18); padding: 46px 44px; display:flex; flex-direction:column; gap:18px; align-self:stretch; margin:0; border-left:1px solid rgba(0,0,0,0.06); overflow-y:auto; }
	.glass h1 { margin:0; font-size:34px; color:var(--accent-a); text-align:center; font-weight:900 }
	.glass p.lead { margin:0; color:#6b7780; text-align:center; font-size:14px }

	/* registration form styles */
	.register-container { width:100%; max-width:700px; padding:0; border-radius:0; background: transparent; }

	.title { text-align:center; color:var(--accent-a); margin-bottom:12px; font-weight:700; font-size:22px; }
	.section-title { color:var(--accent-b); font-size:16px; margin-bottom:8px; font-weight:700; border-left: 3px solid var(--accent-b); padding-left:10px; }
	.input-field { margin:12px 0 }
	.input-field label { display:block; color:var(--accent-a); margin-bottom:6px; font-weight:700; font-size:13px; }
	.input-field input, .input-field select, .input-field textarea { width:100%; padding:10px 12px; border-radius:8px; border:1px solid rgba(0,0,0,0.06); background:transparent; font-family:inherit; font-size:14px; }
	.input-field textarea { resize:vertical; }

	.btn-container { display:flex; justify-content:center; gap:10px; margin-top:20px; margin-bottom:20px; }
	.btn { padding:12px 24px; border-radius:8px; border:none; background: rgba(6,46,63,0.96); color:white; font-weight:600; cursor:pointer; transition:all 0.2s ease; width:100%; }
	.btn:hover { opacity:0.9; }

	.footer-row { display:flex; justify-content:center; align-items:center; margin-top:12px; margin-bottom:20px; color:#6b7780; font-size:14px; gap:4px; }
	.footer-row a { color:#a68a4a; font-weight:700; text-decoration:none; }

	.back-home-mobile { display:none }
	@media (max-width:1000px){ 
		.outer-card{flex-direction:column; align-items:center} 
		.left-visual{display:none} 
		.glass{width:100%; height:auto; border-radius:12px; padding:36px; overflow-y:visible;} 
		.left-visual .back-home { display:none }
		.back-home-mobile { display:inline-flex; position:fixed; top:16px; left:14px; z-index:60; gap:8px; align-items:center; padding:8px 12px; border-radius:999px; text-decoration:none; color:#ffffff; background: rgba(6,46,63,0.96); border:none; font-weight:600; font-size:14px; }
		.back-home-mobile svg { width:14px; height:14px; fill: currentColor; }
	}
</style>

<div class="page-frame">
	<!-- inline sharpen filter -->
	<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute;opacity:0;pointer-events:none">
		<filter id="sharpen">
			<feConvolveMatrix order="3" kernelMatrix="0 -1 0 -1 5 -1 0 -1 0" divisor="1" />
		</filter>
	</svg>
	<div class="outer-card">
		<div class="left-visual" aria-hidden="true">
			<a href="{{ route('seller.login') }}" class="back-home" aria-label="Back to login">
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="width:16px;height:16px;"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z" fill="currentColor"></path></svg>
				<span>Back to login</span>
			</a>

			<div class="art" aria-hidden="true">
				<img src="{{ asset('images/loginbg1.jpg') }}" alt="Artwork" class="login-art tuned" />
			</div>

			<!-- mobile-friendly back -->
			<a href="{{ route('seller.login') }}" class="back-home-mobile" aria-label="Back to login">
				&larr; Login
			</a>
		</div>

		<main class="glass" role="main" aria-labelledby="register-title">
			<h1 id="register-title">Seller Registration</h1>

			<div class="register-container">
				<form method="POST" action="{{ route('seller.register.post') }}" enctype="multipart/form-data">
					@csrf

					<!-- Business Information Section -->
					<div class="section-title">| Business Information</div>
					
					<div class="input-field">
						<label for="store_name">Store Name</label>
						<input id="store_name" name="store_name" type="text" required>
					</div>

					<div class="input-field">
						<label for="owner_name">Owner Full Name</label>
						<input id="owner_name" name="owner_name" type="text" required>
					</div>

					<div class="input-field">
						<label for="business_type">Select Business Type</label>
						<select id="business_type" name="business_type" required>
							<option value="">Select Business Type</option>
							<option value="pharmacy">Pharmacy</option>
							<option value="medical_store">Medical Store</option>
							<option value="distributor">Distributor</option>
							<option value="manufacturer">Manufacturer</option>
						</select>
					</div>

					<div class="input-field">
						<label for="license_number">License / Registration Number</label>
						<input id="license_number" name="license_number" type="text" required>
					</div>

					<div class="input-field">
						<label for="ntn">National Tax Number (NTN)</label>
						<input id="ntn" name="ntn" type="text" required>
					</div>

					<div class="input-field">
						<label for="contact_email">Contact Email</label>
						<input id="contact_email" name="contact_email" type="email" required>
					</div>

					<div class="input-field">
						<label for="phone">Phone Number</label>
						<input id="phone" name="phone" type="tel" required>
					</div>

					<div class="input-field">
						<label for="address">Official Address</label>
						<input id="address" name="address" type="text" required>
					</div>

					<!-- Legal Documents Section -->
					<div class="section-title" style="margin-top:18px;">| Legal Documents</div>

					<div class="input-field">
						<label for="pharmacy_license">Pharmacy License</label>
						<input id="pharmacy_license" name="pharmacy_license" type="file" accept=".pdf,.jpg,.png,.jpeg">
					</div>

					<div class="input-field">
						<label for="business_registration">Business Registration</label>
						<input id="business_registration" name="business_registration" type="file" accept=".pdf,.jpg,.png,.jpeg">
					</div>

					<div class="input-field">
						<label for="owner_cnic">Owner CNIC</label>
						<input id="owner_cnic" name="owner_cnic" type="file" accept=".pdf,.jpg,.png,.jpeg">
					</div>

					<div class="input-field">
						<label for="tax_certificate">Tax Registration Certificate</label>
						<input id="tax_certificate" name="tax_certificate" type="file" accept=".pdf,.jpg,.png,.jpeg">
					</div>

					<!-- Bank / Payment Details Section -->
					<div class="section-title" style="margin-top:18px;">| Bank / Payment Details</div>

					<div class="input-field">
						<label for="bank_account_title">Bank Account Title</label>
						<input id="bank_account_title" name="bank_account_title" type="text" required>
					</div>

					<div class="input-field">
						<label for="bank_account_number">Bank Account Number / IBAN</label>
						<input id="bank_account_number" name="bank_account_number" type="text" required>
					</div>

					<div class="input-field">
						<label for="bank_name">Bank Name & Branch</label>
						<input id="bank_name" name="bank_name" type="text" required>
					</div>

					<div class="input-field">
						<label for="mobile_wallet">Mobile Wallet Option</label>
						<select id="mobile_wallet" name="mobile_wallet" required>
							<option value="">Select Option</option>
							<option value="jazz_cash">Jazz Cash</option>
							<option value="easypaisa">EasyPaisa</option>
							<option value="nayapay">NayaPay</option>
							<option value="none">None</option>
						</select>
					</div>

					<!-- Product Store Setup Section -->
					<div class="section-title" style="margin-top:18px;">| Product Store Setup</div>

					<div class="input-field">
						<label for="store_logo">Store Logo</label>
						<input id="store_logo" name="store_logo" type="file" accept="image/*">
					</div>

					<div class="input-field">
						<label for="medicine_categories">Categories of Medicines Sold</label>
						<input id="medicine_categories" name="medicine_categories" type="text" placeholder="e.g., Antibiotics, Vitamins, Pain Relief">
					</div>

					<div class="input-field">
						<label for="inventory_file">Initial Inventory Upload (File)</label>
						<input id="inventory_file" name="inventory_file" type="file" accept=".csv,.xlsx,.xls">
					</div>

					<div class="input-field">
						<label for="inventory_manual">Enter Inventory Manually (optional)</label>
						<textarea id="inventory_manual" name="inventory_manual" rows="3" placeholder="Product name, quantity, price per unit..."></textarea>
					</div>

					<!-- Login Credentials Section -->
					<div class="section-title" style="margin-top:18px;">| Login Credentials</div>

					<div class="input-field">
						<label for="username">Username / Email</label>
						<input id="username" name="username" type="text" required>
					</div>

					<div class="input-field">
						<label for="password">Password</label>
						<input id="password" name="password" type="password" required>
					</div>

					<div class="btn-container">
						<button type="submit" class="btn">Register</button>
					</div>
				</form>

				<div class="footer-row">
					<small>Already have an account? <a href="{{ route('seller.login') }}">Login</a></small>
				</div>
			</div>
		</main>
	</div>
</div>

@endsection
