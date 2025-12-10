<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-Powered Medical Store</title>

    <style>
        :root {
            --accent-a: #0a1831; /* formal navy */
            --accent-b: #d4a042; /* brighter muted gold for visibility */
            --light: #f4f6fa;
            --topbar-h: 76px; /* header height used to keep content below fixed header */
            --card-bg: #ffffff;
            --text: #0b1b2b;
            --muted: #6b7780;
        }

        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: var(--light);
            color: var(--text);
            padding-top: var(--topbar-h); /* make room for fixed header */
            overflow-x: hidden;
        }

        /* Smooth Page Fade-in */
        body {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Top navigation (TAXPAY-style but for MediEcom) */
        /* fixed header: remains in place and does not move */
        .topbar { display:flex; align-items:center; justify-content:space-between; padding:0 2%; background:#071018; color:#fff; box-shadow:0 10px 34px rgba(2,8,14,0.45); position:fixed; inset:0 0 auto 0; top:0; height:var(--topbar-h); z-index:12000; border-radius:0; }
        .nav-left { display:flex; align-items:center; gap:6px; }
        .brand-link img { display:block; height:56px; width:auto; box-shadow:0 6px 20px rgba(0,0,0,0.3); border-radius:8px; }
        .brand-name { font-weight:900; color:#ffffff; letter-spacing:0.2px; font-size:20px; text-shadow: 0 1px 0 rgba(0,0,0,0.45); }
        .brand-name small { display:block; color:#9fb3c6; font-weight:600; font-size:12px; margin-top:2px }

        .nav-center { display:flex; gap:16px; align-items:center; margin-left:10px; }
        .nav-center a { color:var(--accent-b); text-decoration:none; font-weight:800; display:inline-flex; gap:8px; align-items:center; padding:6px 10px; position:relative; border-radius:8px; font-size:16px }
        /* normalize button-like nav links */
        .nav-link { -webkit-appearance:none; appearance:none; background:transparent; border:0; color:var(--accent-b); font-weight:800; display:inline-flex; gap:8px; align-items:center; padding:8px 12px; border-radius:8px; cursor:pointer; font-size:16px }
        .nav-link:hover, .nav-center a:hover { color:#fff; background: rgba(212,160,66,0.06) }
        .nav-link[aria-expanded="true"], .nav-center a.active { background: rgba(212,160,66,0.09); color:#fff }
        .nav-link:focus { box-shadow: 0 0 0 4px rgba(212,160,66,0.08); outline: none }
        .nav-center a svg { opacity:0.95; transform:translateY(-1px) }
        .nav-center a:hover { color: #ffffff; }

        .nav-actions { display:flex; gap:10px; align-items:center }
        .nav-actions .btn { padding:8px 12px; border-radius:8px; font-weight:700 }
        .nav-actions .btn.signin { background:transparent; color:#fff; border:1px solid rgba(255,255,255,0.06) }
        .nav-actions .btn.seller { background:var(--accent-b); color:var(--accent-a); }

        /* Dropdown menu styles - Hidden */
        .dropdown { display:none !important; }
        .nav-item { position:relative }

        /* Mobile responsive */
        .nav-toggle { display:none; -webkit-appearance:none; appearance:none; background: rgba(255,255,255,0.03); border: none; color:#fff; font-size:22px; padding:10px 12px; border-radius:10px; cursor:pointer }
        .nav-toggle:focus { box-shadow: 0 0 0 4px rgba(212,160,66,0.08); outline: none }
        @media (max-width:900px){
            .nav-center { position:fixed; left:0; right:0; top:var(--topbar-h); background:#071018; flex-direction:column; gap:0; align-items:stretch; padding:12px 6%; transform:translateY(-12px); transition: transform 240ms ease; display:none }
            .nav-center.open { display:flex; transform:translateY(0); box-shadow:0 18px 40px rgba(2,8,14,0.5) }
            .nav-center a{ padding:12px 8px; border-radius:6px }
            .nav-item .dropdown { position:static; box-shadow:none; margin-top:6px; padding-left:8px }
            .nav-toggle { display:inline-flex; align-items:center }
        }

        /* HERO SECTION */
        .hero {
            min-height: 70vh;
            background: linear-gradient(90deg, rgba(10,24,49,0.04), rgba(184,137,43,0.02));
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 40px 8%;
        }

        .hero-text {
            max-width: 600px;
            animation: slideUp 1s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .hero-text h1 {
            font-size: 46px;
            color: var(--accent-a);
            margin-bottom: 14px;
            font-weight:800;
        }

        .hero-text p {
            font-size: 18px;
            color: #333;
        }

        .ai-search-box {
            margin-top: 25px;
            display: flex;
            background: white;
            padding: 12px;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .ai-search-box input {
            flex: 1;
            padding: 12px;
            border: none;
            outline: none;
            font-size: 16px;
        }

        .ai-search-box button {
            background: var(--accent-a);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .ai-search-box button:hover {
            background: rgba(10,24,49,0.9);
        }

        .hero-img {
            width: 420px;
            animation: fadeIn 1.5s ease;
        }

        /* CTA buttons in hero */
        .hero-ctas { margin-top:22px; display:flex; gap:12px; align-items:center }
        .btn-primary {
            background: var(--accent-a);
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight:700;
            text-decoration:none;
            box-shadow: 0 8px 20px rgba(10,24,49,0.12);
        }
        .btn-primary:hover { transform: translateY(-2px); }

        .btn-secondary {
            background: linear-gradient(180deg,var(--accent-b), #a77625);
            color: var(--accent-a);
            padding: 12px 22px;
            border-radius: 10px;
            font-weight:700;
            text-decoration:none;
            box-shadow: 0 6px 18px rgba(184,137,43,0.08);
        }
        .btn-secondary:hover { transform: translateY(-2px); }

        /* CATEGORY SECTION */
        .section {
            padding: 60px 8%;
        }

        .section h2 {
            font-size: 32px;
            color: var(--accent-a);
            margin-bottom: 20px;
        }

        /* .categories and .category-card removed from this page (Shop by Categories) */

        /* FEATURE / BENEFITS */
        .why-us {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 60px;
            align-items: start;
        }

        .why-us-left {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .why-us-right {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .why-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            border-left: 4px solid var(--accent-b);
            display: flex;
            align-items: flex-start;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }

        .why-us-left .why-card {
            padding: 10px 24px;
            gap: 12px;
        }

        .why-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212,160,66,0.1), transparent);
            transition: left 0.6s ease;
        }

        .why-card:hover::before {
            left: 100%;
        }

        .why-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(212,160,66,0.15), rgba(212,160,66,0.05));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform-origin: center;
        }

        .why-us-left .why-card-icon {
            width: 45px;
            height: 45px;
            font-size: 20px;
            border-radius: 10px;
        }

        .why-card:hover .why-card-icon {
            background: linear-gradient(135deg, rgba(212,160,66,0.25), rgba(212,160,66,0.1));
            transform: scale(1.15) rotate(10deg);
        }

        .why-card-content {
            flex: 1;
            position: relative;
            z-index: 1;
        }

        .why-card h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--accent-a);
            margin: 0 0 8px 0;
            transition: color 0.3s ease;
        }

        .why-us-left .why-card h3 {
            font-size: 15px;
            margin: 0 0 6px 0;
        }

        .why-card:hover h3 {
            color: var(--accent-b);
        }

        .why-card p {
            font-size: 14px;
            color: #666;
            margin: 0;
            line-height: 1.6;
            transition: color 0.3s ease;
        }

        .why-us-left .why-card p {
            font-size: 13px;
            line-height: 1.5;
        }

        .why-card:hover p {
            color: #333;
        }

        .why-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(10,24,49,0.15);
            border-left-color: var(--accent-a);
        }

        .why-us-right .why-card {
            border-left: none;
            flex-direction: column;
            gap: 12px;
            padding: 30px;
            text-align: center;
            background: linear-gradient(135deg, rgba(255,255,255,1), rgba(249,250,251,0.5));
            border-top: 3px solid transparent;
            border-image: linear-gradient(90deg, var(--accent-b), rgba(212,160,66,0.3)) 1;
        }

        .why-us-right .why-card:hover {
            border-left: none;
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 50px rgba(212,160,66,0.15);
        }

        @media (max-width:768px) {
            .why-us {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .why-us-right {
                grid-template-columns: 1fr;
            }
            .why-section-title {
                font-size: 32px;
            }
        }

        /* HERO METRICS / IMPROVED STYLE */
        .metrics-grid { display:flex; gap:22px; align-items:stretch; }
        .metric-card { flex:1; background: linear-gradient(180deg,#ffffff,#fcfdff); padding:26px 28px; border-radius:16px; box-shadow: 0 18px 46px rgba(10,24,49,0.06); position:relative; overflow:hidden; border:1px solid rgba(10,24,49,0.04); transition: transform 320ms cubic-bezier(.2,.9,.2,1), box-shadow 320ms ease, background 320ms ease; }
        .metric-card::after{ content:''; position:absolute; right:-40px; bottom:-40px; width:220px; height:220px; background: radial-gradient(circle at 20% 20%, rgba(212,160,66,0.12), transparent 30%); transform:rotate(16deg); border-radius:50%; pointer-events:none; }
        .metric-card:hover{ transform: translateY(-8px); box-shadow: 0 34px 120px rgba(10,24,49,0.12); }
        .metric-value { font-size:36px; font-weight:900; color:var(--accent-a); letter-spacing:0.5px; }
        .metric-sub { color:var(--muted); margin-top:8px; font-size:14px; }
        /* micro accent label on top-left */
        .metric-badge { position:absolute; left:18px; top:16px; background:linear-gradient(180deg, rgba(212,160,66,0.12), rgba(212,160,66,0.04)); color:var(--accent-b); padding:6px 10px; border-radius:8px; font-weight:800; font-size:12px; box-shadow:0 6px 16px rgba(212,160,66,0.04); }

        /* reveal animation */
        .metric-card { transform: translateY(18px); opacity:0; transition: transform 420ms cubic-bezier(.2,.9,.2,1), opacity 420ms ease, box-shadow 320ms ease; }
        .metric-card.in-view{ transform: translateY(0); opacity:1; }

        @media (max-width:900px){ .metrics-grid{ flex-direction:column; gap:16px;} .metric-value{font-size:28px} }

        /* DOCTOR SUGGESTIONS (cards like attachments) */
        .doctor-suggestions { padding:48px 8%; background: linear-gradient(180deg, rgba(244,250,249,0.7), rgba(255,255,255,0.0)); }
        .doctor-suggestions h2 { font-size:36px; color:var(--accent-a); margin:0 0 18px; text-align:center; }
        .doctor-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:28px; align-items:stretch; margin-top:18px; }
        .doctor-card { background: linear-gradient(180deg,#ffffff,#fbfbff); border-radius:14px; padding:34px; box-shadow: 0 18px 48px rgba(10,24,49,0.06); display:flex; flex-direction:column; justify-content:space-between; min-height:340px; }
        .doctor-card .quote-icon { width:46px; height:46px; border-radius:10px; background: rgba(250,238,210,0.7); display:inline-flex; align-items:center; justify-content:center; font-size:22px; color:var(--accent-b); }
        .rating { margin-top:12px; color: #f2b01e; font-size:15px; }
        .doctor-quote { margin:18px 0; font-style:italic; color:#123; line-height:1.7; }
        .doctor-footer { display:flex; align-items:center; gap:16px; padding-top:14px; border-top:1px solid rgba(10,24,49,0.04); margin-top:10px; }
        .avatar-initial { width:56px; height:56px; border-radius:50%; background:var(--accent-b); color:var(--accent-a); display:flex; align-items:center; justify-content:center; font-weight:800; box-shadow:0 8px 18px rgba(10,24,49,0.06); }
        .person-name { font-weight:800; color:var(--accent-a); }
        .person-role { font-size:13px; font-weight:700; color:var(--accent-b); margin-top:4px; }
        .person-company { font-size:13px; color:#7a8790; }

        @media (max-width:1000px){ .doctor-grid{ grid-template-columns:repeat(2,1fr);} }                                                                                                                                                                                
        @media (max-width:700px){ .doctor-grid{ grid-template-columns:1fr;} .doctor-suggestions h2{font-size:28px;} }

        /* FOOTER (dark, multi-column layout) */
        .site-footer { background: linear-gradient(180deg, #020100, #080504 60%); color: #d6cabd; padding:64px 6% 26px; margin-top:60px; border-top: 1px solid rgba(255,255,255,0.03); }
        .site-footer .footer-grid { display:grid; grid-template-columns: 1.6fr repeat(3,1fr); gap:40px; align-items:start; max-width:1200px; margin:0 auto; }
        .site-footer .brand { color:#fff; display:flex; gap:18px; align-items:flex-start; }
        .site-footer .brand img { width:44px; height:auto; border-radius:8px; box-shadow: 0 8px 30px rgba(0,0,0,0.6); }
        .site-footer .brand h4 { margin:0 0 8px 0; color:#fff; font-size:18px; letter-spacing:0.6px; }
        .site-footer .brand p { margin:0 0 18px 0; color:rgba(255,255,255,0.75); max-width:380px; line-height:1.6; font-size:14px }

        .footer-contact { margin-top:6px; display:flex; flex-direction:column; gap:14px; color:rgba(255,255,255,0.85); font-size:14px }
        .footer-contact .contact-item { display:flex; gap:12px; align-items:center; color:rgba(255,255,255,0.85); }
        .footer-contact .contact-item svg { opacity:0.95; }

        .footer-col h5 { color: #fff; font-weight:900; margin-bottom:14px; font-size:13px; letter-spacing:1px; }
        .footer-col ul { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px }
        .footer-col a { color: rgba(255,255,255,0.78); text-decoration:none; font-weight:600; font-size:14px }
        .footer-col a:hover { color: var(--accent-b); }

        .footer-socials { display:flex; gap:12px; margin-top:8px }
        .footer-socials a { width:44px; height:44px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; border:1px solid rgba(255,255,255,0.04); color:var(--accent-b); background: transparent; text-decoration:none }

        .site-footer .copyright { text-align:center; margin-top:28px; padding-top:18px; border-top: 1px solid rgba(255,255,255,0.03); color: rgba(255,255,255,0.6); font-size:13px }

        @media (max-width:960px){ .site-footer .footer-grid{ grid-template-columns:1fr; gap:22px } .site-footer .brand p{ max-width:100% } .footer-contact{ font-size:13px } }

        /* Features Section */
        .features-section { display:none; padding:80px 8%; background:#f9fafb; text-align:center; }
        .features-section.active { display:block; }
        .features-subtitle { color:var(--accent-b); font-weight:700; font-size:14px; letter-spacing:1px; text-transform:uppercase; margin-bottom:16px; }
        .features-title { font-size:48px; font-weight:900; color:var(--accent-a); margin-bottom:20px; }
        .features-desc { font-size:16px; color:#666; max-width:800px; margin:0 auto 60px; line-height:1.6; }
        .features-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:30px; margin-top:40px; }
        .feature-card { background:white; border-radius:16px; padding:40px 30px; box-shadow:0 4px 20px rgba(10,24,49,0.08); text-align:left; transition:0.3s; }
        .feature-card:hover { transform:translateY(-8px); box-shadow:0 12px 40px rgba(10,24,49,0.15); }
        .feature-icon { width:60px; height:60px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:32px; margin-bottom:20px; }
        .feature-icon.icon-1 { background:rgba(212,160,66,0.1); }
        .feature-icon.icon-2 { background:rgba(10,24,49,0.1); }
        .feature-icon.icon-3 { background:rgba(100,200,150,0.1); }
        .feature-icon.icon-4 { background:rgba(52,168,219,0.1); }
        .feature-card h3 { font-size:18px; font-weight:800; color:var(--accent-a); margin:0 0 12px 0; text-transform:uppercase; letter-spacing:0.5px; }
        .feature-card h4 { font-size:22px; font-weight:700; color:var(--accent-a); margin:12px 0 16px 0; }
        .feature-card p { color:#666; font-size:15px; line-height:1.6; margin:0 0 20px 0; }
        .feature-card a { color:var(--accent-b); text-decoration:none; font-weight:700; font-size:14px; display:inline-flex; align-items:center; gap:8px; }
        .feature-card a:hover { gap:12px; }

        /* Contact Us Section */
        .contact-section { display:none; padding:0; background:#f0f4f8; }
        .contact-section.active { display:block; }
        .contact-hero { background:linear-gradient(135deg, rgba(10,24,49,0.05), rgba(212,160,66,0.03)); padding:80px 8%; text-align:center; border-bottom:1px solid rgba(10,24,49,0.1); }
        .contact-title { font-size:48px; font-weight:900; color:var(--accent-a); margin:0 0 20px 0; }
        .contact-subtitle { font-size:18px; color:#666; max-width:800px; margin:0 auto; line-height:1.6; }
        .contact-cards { display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:30px; padding:60px 8%; }
        .contact-card { background:white; border-radius:16px; padding:40px; text-align:center; box-shadow:0 4px 20px rgba(10,24,49,0.08); transition:0.3s; }
        .contact-card:hover { transform:translateY(-8px); box-shadow:0 12px 40px rgba(10,24,49,0.15); }
        .contact-card-icon { width:80px; height:80px; border-radius:16px; background:rgba(212,160,66,0.08); display:flex; align-items:center; justify-content:center; margin:0 auto 24px; font-size:40px; }
        .contact-card h3 { font-size:20px; font-weight:800; color:var(--accent-a); margin:0 0 12px 0; }
        .contact-card p { color:#666; font-size:15px; margin:0; line-height:1.6; }
        .contact-card a { color:var(--accent-a); text-decoration:none; font-weight:700; }
        .contact-card a:hover { color:var(--accent-b); }
        
        /* Contact Form Section */
        .contact-form-section { padding:60px 8%; background:white; }
        .form-container { max-width:1000px; margin:0 auto; display:grid; grid-template-columns:1fr 2fr; gap:60px; }
        .form-benefits { padding:20px; }
        .form-benefits h2 { font-size:32px; font-weight:900; color:var(--accent-a); margin:0 0 40px 0; }
        .form-benefit { display:flex; gap:20px; margin-bottom:40px; }
        .form-benefit-icon { width:60px; height:60px; border-radius:12px; background:rgba(212,160,66,0.1); display:flex; align-items:center; justify-content:center; font-size:28px; flex-shrink:0; }
        .form-benefit h3 { font-size:18px; font-weight:800; color:var(--accent-a); margin:0 0 8px 0; }
        .form-benefit p { color:#666; font-size:14px; margin:0; }
        
        .contact-form { }
        .contact-form h2 { font-size:32px; font-weight:900; color:var(--accent-a); margin:0 0 12px 0; }
        .contact-form-desc { color:#666; font-size:15px; margin:0 0 30px 0; }
        .form-group { margin-bottom:20px; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .form-group label { display:block; font-weight:700; color:var(--accent-a); margin-bottom:8px; font-size:14px; }
        .form-group input, .form-group textarea { width:100%; padding:12px 16px; border:1px solid rgba(10,24,49,0.1); border-radius:10px; font-family:inherit; font-size:14px; transition:0.3s; }
        .form-group input:focus, .form-group textarea:focus { outline:none; border-color:var(--accent-b); box-shadow:0 0 0 4px rgba(212,160,66,0.1); }
        .form-group textarea { resize:vertical; min-height:140px; }
        .submit-btn { background:var(--accent-a); color:white; border:none; padding:14px 32px; border-radius:10px; font-weight:700; font-size:16px; cursor:pointer; transition:0.3s; width:100%; }
        .submit-btn:hover { background:rgba(10,24,49,0.9); transform:translateY(-2px); }
        
        @media (max-width:768px) {
            .form-container { grid-template-columns:1fr; gap:40px; }
            .features-title, .contact-title { font-size:32px; }
            .features-grid, .contact-cards { grid-template-columns:1fr; }
        }

        /* Help center / FAQ section (accordion) */
        .faq-section { display:none; padding:80px 8%; background: #fff; }
        .faq-section.active { display:block; }
        .faq-header { text-align:center; margin-bottom:36px; }
        .faq-title { font-size:40px; color:var(--accent-a); font-weight:900; margin:0 0 8px; }
        .faq-subtitle { color:#6f7b84; margin:0 auto; max-width:760px; }

        .faq-wrap { max-width:980px; margin:32px auto 0; }
        .faq-accordion { display:flex; flex-direction:column; gap:18px; }

        .faq-item { background: linear-gradient(180deg,#fbfdff,#ffffff); border-radius:14px; padding:18px 22px; box-shadow: 0 8px 28px rgba(7,16,24,0.06); border: 1px solid rgba(11,27,43,0.06); overflow:hidden; }
        .faq-item.active { border-color: rgba(212,160,66,0.85); box-shadow: 0 20px 60px rgba(10,24,49,0.08); }

        .faq-question { display:flex; align-items:center; gap:16px; cursor:pointer; user-select:none; }
        .faq-question .faq-icon { width:54px; height:54px; display:flex; align-items:center; justify-content:center; border-radius:12px; background: linear-gradient(180deg, rgba(212,160,66,0.08), rgba(212,160,66,0.02)); font-size:20px; color:var(--accent-a); flex-shrink:0; }
        .faq-question h4 { margin:0; font-size:18px; font-weight:800; color:var(--accent-a); flex:1; }
        .faq-question .faq-arrow { width:40px; height:40px; display:flex; align-items:center; justify-content:center; color:var(--accent-b); border-radius:10px; }

        .faq-answer { max-height:0; overflow:hidden; transition:max-height 320ms ease, padding 320ms ease; padding:0 0; color:#37424a; font-size:14px; }
        .faq-item.active .faq-answer { padding:14px 0 6px; max-height:480px; }

        /* answer content style */
        .faq-answer p { margin:0; color:#54616a; line-height:1.6; }

        /* keyboard focus styles */
        .faq-question:focus { outline: none; }
        .faq-question:focus-visible { box-shadow: 0 0 0 4px rgba(212,160,66,0.10); border-radius:8px; }

        @media (max-width:900px) {
            .faq-title { font-size:28px; }
            .faq-wrap { padding: 0 12px; }
        }
    </style>
</head>

<body>

    <header class="topbar" role="navigation" aria-label="Main navigation">
        <div class="nav-left">
            <a href="{{ url('/') }}" class="brand-link" aria-label="MediEcom home">
                <img src="{{ asset('images/medi-ecom-logo.svg') }}" alt="MediEcom logo" style="height:64px; width:auto; display:block">
            </a>

            <button class="nav-toggle" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">☰</button>

            <nav id="main-nav" class="nav-center" role="navigation" aria-label="Primary">

            <a href="#" data-action="features">Features</a>
            <a href="#" data-action="support">Support</a>
            <a href="#" data-action="about">About Us</a>
            <a href="#" data-action="help">Help Center</a>

            </nav>
        </div>

        <!-- Nav actions removed (sign-in buttons were intentionally removed) -->
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-text">
            <h1>Your AI-Powered Medical & Healthcare Store</h1>
            <p>Search products using natural language. Get recommendations, alternatives, and safe medication suggestions — powered by AI.</p>

            <div class="ai-search-box">
                <input type="text" placeholder="Search using AI... (e.g., best pain relief medicine)">
                <button>Search</button>
            </div>

            <div class="hero-ctas">
                <a href="{{ route('buyer.login') }}" class="btn-primary" aria-label="Continue as buyer">Continue as buyer</a>
                <a href="{{ route('seller.login') }}" class="btn-secondary" aria-label="Continue as seller">Continue as seller</a>
            </div>
        </div>

        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" class="hero-img">
    </section>

    <!-- FEATURES SECTION -->
    <section class="features-section" id="features-section">
        <span class="features-subtitle">Powerful Capabilities</span>
        <h2 class="features-title">Everything You Need to Manage Healthcare</h2>
        <p class="features-desc">Our complete suite of AI-powered tools handles intelligent search, smart recommendations, automated discovery, and full compliance with healthcare standards.</p>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon icon-1">📄</div>
                <h3>AI-POWERED SEARCH</h3>
                <h4>Natural Language Search</h4>
                <p>Search using everyday language to find medications, supplements, and medical products with AI-powered understanding.</p>
                <a href="#">Learn more →</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon icon-2">🏷️</div>
                <h3>SMART CATEGORIZATION</h3>
                <h4>Intelligent Classification</h4>
                <p>Automatically categorize products by medical use, safety profile, and compatibility using advanced machine learning models.</p>
                <a href="#">Learn more →</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon icon-3">⚡</div>
                <h3>FAST RECOMMENDATIONS</h3>
                <h4>Real-Time Suggestions</h4>
                <p>Get instant recommendations for alternatives and safer options with sub-120ms latency. Always up-to-date with latest healthcare standards.</p>
                <a href="#">Learn more →</a>
            </div>

            <div class="feature-card">
                <div class="feature-icon icon-4">✅</div>
                <h3>COMPLIANCE READY</h3>
                <h4>Healthcare Standards</h4>
                <p>100% compliant with healthcare regulations and safety guidelines. All products verified and certified by trusted medical professionals.</p>
                <a href="#">Learn more →</a>
            </div>
        </div>
    </section>

    <!-- CONTACT US SECTION -->
    <section class="contact-section" id="contact-section">
        <div class="contact-hero">
            <h1 class="contact-title">Get in Touch</h1>
            <p class="contact-subtitle">Have questions? Our team is here to help you with healthcare solutions, compliance, and support.</p>
        </div>

        <div class="contact-cards">
            <div class="contact-card">
                <div class="contact-card-icon">☎️</div>
                <h3>Phone</h3>
                <p>+92 (300) XXX-XXXX<br>Monday - Friday, 9AM - 6PM PKT</p>
            </div>

            <div class="contact-card">
                <div class="contact-card-icon">✉️</div>
                <h3>Email</h3>
                <p><a href="mailto:support@mediEcom.ai">support@mediEcom.ai</a><br>We respond within 24 hours</p>
            </div>

            <div class="contact-card">
                <div class="contact-card-icon">⏰</div>
                <h3>Support</h3>
                <p>24/7 Available<br>Priority Support</p>
            </div>
        </div>
    </section>

    <!-- CONTACT FORM SECTION -->
    <section class="contact-form-section" id="contact-form-section" style="display:none;">
        <div class="form-container">
            <div class="form-benefits">
                <h2>Send us a Message</h2>
                <div class="form-benefit">
                    <div class="form-benefit-icon">⚡</div>
                    <div>
                        <h3>Fast Response Times</h3>
                        <p>We prioritize your inquiries and respond quickly</p>
                    </div>
                </div>
                <div class="form-benefit">
                    <div class="form-benefit-icon">👥</div>
                    <div>
                        <h3>Expert Support Team</h3>
                        <p>Healthcare professionals ready to assist you</p>
                    </div>
                </div>
                <div class="form-benefit">
                    <div class="form-benefit-icon">🔒</div>
                    <div>
                        <h3>Confidential & Secure</h3>
                        <p>Your information is safe with us</p>
                    </div>
                </div>
            </div>

            <form class="contact-form" id="contact-form">
                <h2>Send us a Message</h2>
                <p class="contact-form-desc">Fill out the form below and our team will get back to you as soon as possible.</p>

                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" placeholder="Enter your phone number">
                    </div>
                    <div class="form-group">
                        <label>Company/Organization</label>
                        <input type="text" placeholder="Your company name">
                    </div>
                </div>

                <div class="form-group">
                    <label>Subject *</label>
                    <input type="text" placeholder="What is this about?" required>
                </div>

                <div class="form-group">
                    <label>Message *</label>
                    <textarea placeholder="Tell us more about your inquiry..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">✈️ Send Message</button>
            </form>
        </div>
    </section>

    <!-- HERO BRIEF: Metrics + Testimonial -->
    <section class="section hero-brief" style="padding-top:36px;padding-bottom:28px">
        <div style="display:flex;gap:28px;align-items:flex-start;flex-wrap:wrap;">
            <div class="metrics-grid">
                <div class="metric-card" data-id="m1">
                    <div class="metric-badge">Products</div>
                    <div class="metric-value">1M+</div>
                    <div class="metric-sub">Products indexed & AI-categorized</div>
                </div>

                <div class="metric-card" data-id="m2">
                    <div class="metric-badge">Trust</div>
                    <div class="metric-value">98%</div>
                    <div class="metric-sub">Verified seller compliance</div>
                </div>

                <div class="metric-card" data-id="m3">
                    <div class="metric-badge">Latency</div>
                    <div class="metric-value">&gt;120ms</div>
                    <div class="metric-sub">Average AI recommendation latency</div>
                </div>
            </div>

            <!-- testimonials removed as requested -->
        </div>
    </section>

    <!-- DOCTOR SUGGESTIONS (new section matching provided layout) -->
    <section class="doctor-suggestions">
        <h2>Doctor Suggestions</h2>
        <div class="doctor-grid">
            <div class="doctor-card">
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
                        <div class="quote-icon">“</div>
                        <div class="rating">★★★★★</div>
                    </div>

                    <div class="doctor-quote">"Recommended for acute respiratory symptoms: use short course of cough syrup A and combine with a decongestant only if needed. Monitor for side effects."</div>
                </div>

                <div class="doctor-footer">
                    <div class="avatar-initial">AK</div>
                    <div class="person-meta">
                        <div class="person-name">Dr. Ahmed Khan</div>
                        <div class="person-role">Consultant, Pulmonology</div>
                        <div class="person-company">CityCare Medical Centre</div>
                    </div>
                </div>
            </div>

            <div class="doctor-card">
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
                        <div class="quote-icon">“</div>
                        <div class="rating">★★★★★</div>
                    </div>

                    <div class="doctor-quote">"For mild aches and pains, consider alternating acetaminophen and NSAID for short periods — advise hydration and avoid long-term NSAID use without supervision."</div>
                </div>

                <div class="doctor-footer">
                    <div class="avatar-initial" style="background:#24b39e;color:white">FA</div>
                    <div class="person-meta">
                        <div class="person-name">Dr. Fatima Ali</div>
                        <div class="person-role">General Practitioner</div>
                        <div class="person-company">Green Valley Clinic</div>
                    </div>
                </div>
            </div>

            <div class="doctor-card">
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
                        <div class="quote-icon">“</div>
                        <div class="rating">★★★★★</div>
                    </div>

                    <div class="doctor-quote">"Vitamins: iron for confirmed deficiency, vitamin D when low. Avoid unnecessary multivitamins unless deficiency or dietary restriction is present."</div>
                </div>

                <div class="doctor-footer">
                    <div class="avatar-initial" style="background:#f6b24a;color:white">HM</div>
                    <div class="person-meta">
                        <div class="person-name">Dr. Hassan Malik</div>
                        <div class="person-role">Clinical Pharmacologist</div>
                        <div class="person-company">HealthWorks Labs</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="section">
        <h2 class="why-section-title">Why Choose Our AI Marketplace?</h2>
        <p class="why-section-desc">We combine cutting-edge AI technology with healthcare expertise to make finding quality medical products effortless.</p>

        <div class="why-us">
            <div class="why-us-left">
                <div class="why-card">
                    <div class="why-card-icon">⚡</div>
                    <div class="why-card-content">
                        <h3>AI-Powered Search</h3>
                        <p>Get accurate results instantly with our AI-powered search engine. Find medications and products in seconds, not minutes.</p>
                    </div>
                </div>

                <div class="why-card">
                    <div class="why-card-icon">🛡️</div>
                    <div class="why-card-content">
                        <h3>Verified & Safe</h3>
                        <p>All products and sellers are verified by healthcare professionals. Your safety is our top priority with full compliance.</p>
                    </div>
                </div>

                <div class="why-card">
                    <div class="why-card-icon">👥</div>
                    <div class="why-card-content">
                        <h3>Expert Support</h3>
                        <p>Our healthcare experts are always available to help. Get personalized assistance with product recommendations.</p>
                    </div>
                </div>

                <div class="why-card">
                    <div class="why-card-icon">📊</div>
                    <div class="why-card-content">
                        <h3>Smart Insights</h3>
                        <p>AI-powered analytics help you understand product alternatives and make informed healthcare decisions quickly.</p>
                    </div>
                </div>
            </div>

            <div class="why-us-right">
                <div class="why-card">
                    <div class="why-card-icon">🔍</div>
                    <div class="why-card-content">
                        <h3>Smart Search</h3>
                        <p>Search using natural language and AI understands your healthcare needs</p>
                    </div>
                </div>

                <div class="why-card">
                    <div class="why-card-icon">🤖</div>
                    <div class="why-card-content">
                        <h3>AI Processing</h3>
                        <p>Advanced algorithms process and categorize products automatically for you</p>
                    </div>
                </div>

                <div class="why-card">
                    <div class="why-card-icon">✓</div>
                    <div class="why-card-content">
                        <h3>Quality Assured</h3>
                        <p>All products verified and reviewed by healthcare professionals</p>
                    </div>
                </div>

                <div class="why-card">
                    <div class="why-card-icon">📤</div>
                    <div class="why-card-content">
                        <h3>Easy Access</h3>
                        <p>Download prescriptions, reports, and share with your healthcare provider</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HELP CENTER / FAQ -->
    <section class="faq-section" id="help-center">
        <div class="faq-header">
            <h2 class="faq-title">Frequently Asked Questions</h2>
            <p class="faq-subtitle">Everything you need to know about MediEcom and our AI services.</p>
        </div>

        <div class="faq-wrap">
            <div class="faq-accordion" role="list">
                <div class="faq-item" data-id="q1" tabindex="0">
                    <div class="faq-question" role="button" aria-expanded="false" aria-controls="a1">
                        <div class="faq-icon">❓</div>
                        <h4>What is MediEcom and how does AI help?</h4>
                        <div class="faq-arrow">▾</div>
                    </div>
                    <div class="faq-answer" id="a1" role="region" aria-hidden="true">
                        <p>MediEcom is an AI-powered healthcare marketplace for buying verified medical products. Our AI helps by categorizing products, suggesting alternatives, and surfacing safer options quickly.</p>
                    </div>
                </div>

                <div class="faq-item" data-id="q2" tabindex="0">
                    <div class="faq-question" role="button" aria-expanded="false" aria-controls="a2">
                        <div class="faq-icon">🔒</div>
                        <h4>Is my data safe with MediEcom?</h4>
                        <div class="faq-arrow">▾</div>
                    </div>
                    <div class="faq-answer" id="a2" role="region" aria-hidden="true">
                        <p>Yes — data is protected with industry-standard encryption, strict access controls, and compliant storage practices. We only share what’s necessary to deliver services.</p>
                    </div>
                </div>

                <div class="faq-item" data-id="q3" tabindex="0">
                    <div class="faq-question" role="button" aria-expanded="false" aria-controls="a3">
                        <div class="faq-icon">👥</div>
                        <h4>Who can use MediEcom?</h4>
                        <div class="faq-arrow">▾</div>
                    </div>
                    <div class="faq-answer" id="a3" role="region" aria-hidden="true">
                        <p>MediEcom serves buyers, verified sellers (pharmacies and suppliers), and integration partners. It’s suitable for clinics, pharmacies, and end consumers seeking verified medical supplies.</p>
                    </div>
                </div>

                <div class="faq-item" data-id="q4" tabindex="0">
                    <div class="faq-question" role="button" aria-expanded="false" aria-controls="a4">
                        <div class="faq-icon">💸</div>
                        <h4>How are prices and delivery handled?</h4>
                        <div class="faq-arrow">▾</div>
                    </div>
                    <div class="faq-answer" id="a4" role="region" aria-hidden="true">
                        <p>Prices are provided by sellers and may include shipping. We show delivery options at checkout and support multiple shipping partners depending on your location.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer" role="contentinfo">
        <div class="footer-grid">
            <div class="brand">
                <img src="{{ asset('images/medi-ecom-logo.svg') }}" alt="MediEcom logo">
                <div>
                    <h4>MediEcom</h4>
                    <p>MediEcom is an AI-powered healthcare marketplace connecting buyers with verified sellers and safe products. We use smart recommendations to make it easier to find the right healthcare items quickly and reliably.</p>

                    <div class="footer-contact">
                        <div class="contact-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 7a2 2 0 012-2h3.6a1 1 0 01.98.8l.7 4.2a1 1 0 01-.3.86L6.6 13.4a14.9 14.9 0 006.0 6.0l2.54-2.09a1 1 0 01.86-.3l4.2.7a1 1 0 01.8.98V20a2 2 0 01-2 2H4a2 2 0 01-2-2V7z" fill="rgba(255,255,255,0.9)"/></svg> +92 (300) 555-0100</div>
                        <div class="contact-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 6.5A2.5 2.5 0 014.5 4h15A2.5 2.5 0 0122 6.5v11A2.5 2.5 0 0119.5 20h-15A2.5 2.5 0 012 17.5v-11z" stroke="rgba(255,255,255,0.85)" stroke-width="1.2" fill="none"/><path d="M3 6.75l9 6 9-6" stroke="rgba(255,255,255,0.85)" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/></svg> <a href="mailto:support@mediecom.ai">support@mediecom.ai</a></div>
                        <div class="contact-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2v3" stroke="rgba(255,255,255,0.85)" stroke-width="1.6" stroke-linecap="round"/><path d="M4 7h16" stroke="rgba(255,255,255,0.85)" stroke-width="1.6" stroke-linecap="round"/><path d="M5 11h14" stroke="rgba(255,255,255,0.85)" stroke-width="1.6" stroke-linecap="round"/><path d="M6 20h12" stroke="rgba(255,255,255,0.85)" stroke-width="1.6" stroke-linecap="round"/></svg> 24/7 Support Available</div>

                        <div class="footer-socials">
                            <a href="#" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M22 12.07C22 6.5 17.52 2 12 2S2 6.5 2 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.04H7.9v-2.9h2.54V9.41c0-2.5 1.49-3.88 3.77-3.88 1.09 0 2.24.2 2.24.2v2.47h-1.26c-1.24 0-1.62.77-1.62 1.56v1.86h2.76l-.44 2.9h-2.32v7.04C18.34 21.25 22 17.1 22 12.07z" fill="currentColor"/></svg></a>
                            <a href="#" aria-label="Twitter"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M22 5.9c-.6.26-1.26.44-1.95.52.7-.42 1.24-1.08 1.5-1.86-.64.38-1.36.66-2.12.8A3.49 3.49 0 0012.5 8a9.9 9.9 0 01-7.2-3.66 3.5 3.5 0 001.08 4.66c-.55-.02-1.07-.17-1.52-.42v.04c0 1.7 1.22 3.13 2.83 3.45-.42.12-.86.18-1.32.06.37 1.18 1.47 2.04 2.75 2.06A7.04 7.04 0 013 19.3 9.8 9.8 0 008.44 21c6.28 0 9.73-5.22 9.73-9.74v-.44c.66-.48 1.24-1.1 1.7-1.8-.6.26-1.25.44-1.95.52z" fill="currentColor"/></svg></a>
                            <a href="#" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4.98 3.5C4.98 4.8 3.9 6 2.5 6S0 4.8 0 3.5 1.08 1 2.5 1s2.48 1.2 2.48 2.5zM0 8h5v14H0zM8 8h4.8v2h.1c.7-1.2 2.4-2.5 5-2.5 5.3 0 6.2 3.5 6.2 8.1V22h-5v-7.6c0-1.8-.03-4.2-2.6-4.2-2.6 0-3 2-3 4v7.8H8V8z" fill="currentColor"/></svg></a>
                            <a href="#" aria-label="Email"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M2 6.5A2.5 2.5 0 014.5 4h15A2.5 2.5 0 0122 6.5v11A2.5 2.5 0 0119.5 20h-15A2.5 2.5 0 012 17.5v-11z" stroke="currentColor" stroke-width="1.2" fill="none"/></svg></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-col">
                <h5>PRODUCT</h5>
                <ul>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">Browse Products</a></li>
                    <li><a href="#">Categories</a></li>
                    <li><a href="#">How it works</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>SERVICES</h5>
                <ul>
                    <li><a href="#">For Buyers</a></li>
                    <li><a href="#">For Sellers</a></li>
                    <li><a href="#">For Clinics</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>SUPPORT</h5>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Policies</a></li>
                </ul>
            </div>
        </div>

        <div class="copyright">© 2025 MediEcom. All rights reserved.</div>
    </footer>

    <script>
        (function(){
            /* Testimonials carousel removed */

            /* Responsive nav toggle */
            const navToggle = document.querySelector('.nav-toggle');
            const mainNav = document.getElementById('main-nav');
            if(navToggle && mainNav){
                navToggle.addEventListener('click', (e)=>{
                    const expanded = navToggle.getAttribute('aria-expanded') === 'true';
                    navToggle.setAttribute('aria-expanded', (!expanded).toString());
                    mainNav.classList.toggle('open', !expanded);
                    mainNav.setAttribute('aria-hidden', expanded ? 'true' : 'false');
                });

                // Close nav when clicking outside
                document.addEventListener('click', (ev)=>{
                    if(!mainNav.contains(ev.target) && !navToggle.contains(ev.target)){
                        navToggle.setAttribute('aria-expanded','false');
                        mainNav.classList.remove('open');
                        mainNav.setAttribute('aria-hidden','true');
                    }
                });
            }

            /* Consolidated nav handling (delegated) */
            const mainNavEl = document.getElementById('main-nav');
            const featuresSection = document.getElementById('features-section');
            const contactSection = document.getElementById('contact-section');
            const contactFormSection = document.getElementById('contact-form-section');
            const mainContentEl = document.querySelector('.hero');
            const heroBriefEl = document.querySelector('.hero-brief');
            const helpSection = document.getElementById('help-center');

            if(mainNavEl){
                mainNavEl.addEventListener('click', (e)=>{
                    const a = e.target.closest('a[data-action]');
                    if(!a) return;
                    e.preventDefault();
                    const action = a.getAttribute('data-action');

                    if(action === 'features'){
                        const isActive = featuresSection && featuresSection.classList.contains('active');
                        if(isActive){
                            featuresSection.classList.remove('active');
                            if(mainContentEl) mainContentEl.style.display = 'flex';
                            if(heroBriefEl) heroBriefEl.style.display = 'block';
                        } else {
                            featuresSection && featuresSection.classList.add('active');
                            contactSection && contactSection.classList.remove('active');
                            if(helpSection) helpSection.classList.remove('active');
                            if(typeof closeAllFAQs === 'function') closeAllFAQs();
                            if(contactFormSection) contactFormSection.style.display = 'none';
                            if(mainContentEl) mainContentEl.style.display = 'none';
                            if(heroBriefEl) heroBriefEl.style.display = 'none';
                        }
                        window.scrollTo({top:0,behavior:'smooth'});
                    }

                    if(action === 'support'){
                        const isActive = contactSection && contactSection.classList.contains('active');
                        if(isActive){
                            contactSection.classList.remove('active');
                            if(contactFormSection) contactFormSection.style.display = 'none';
                            if(mainContentEl) mainContentEl.style.display = 'flex';
                            if(heroBriefEl) heroBriefEl.style.display = 'block';
                        } else {
                            contactSection && contactSection.classList.add('active');
                            if(contactFormSection) contactFormSection.style.display = 'block';
                            featuresSection && featuresSection.classList.remove('active');
                            if(helpSection) helpSection.classList.remove('active');
                            if(typeof closeAllFAQs === 'function') closeAllFAQs();
                            if(mainContentEl) mainContentEl.style.display = 'none';
                            if(heroBriefEl) heroBriefEl.style.display = 'none';
                        }
                        window.scrollTo({top:0,behavior:'smooth'});
                    }

                    if(action === 'help'){
                        // toggle inline FAQ section and scroll to it
                        const isActive = helpSection && helpSection.classList.contains('active');
                        if(isActive){
                            helpSection.classList.remove('active');
                            if(typeof closeAllFAQs === 'function') closeAllFAQs();
                            if(mainContentEl) mainContentEl.style.display = 'flex';
                            if(heroBriefEl) heroBriefEl.style.display = 'block';
                        } else {
                            // show faq, hide others
                            helpSection && helpSection.classList.add('active');
                            featuresSection && featuresSection.classList.remove('active');
                            contactSection && contactSection.classList.remove('active');
                            if(contactFormSection) contactFormSection.style.display = 'none';
                            if(mainContentEl) mainContentEl.style.display = 'none';
                            if(heroBriefEl) heroBriefEl.style.display = 'none';

                            // Leave FAQs closed by default; allow user to open one intentionally

                            // smooth-scroll to the FAQ section, accounting for a topbar if present
                            setTimeout(()=>{
                                if(helpSection){
                                    const headerEl = document.querySelector('.topbar') || document.querySelector('header');
                                    const headerOffset = headerEl ? headerEl.offsetHeight + 12 : 24;
                                    const rect = helpSection.getBoundingClientRect();
                                    const targetY = window.scrollY + rect.top - headerOffset;
                                    window.scrollTo({ top: Math.max(0, targetY), behavior: 'smooth' });
                                }
                            }, 40);
                        }
                    }
                });
            }

            /* Hero brief metric cards: reveal on scroll with stagger */
            const metricCards = Array.from(document.querySelectorAll('.metric-card'));
            if(metricCards.length){
                const io = new IntersectionObserver((entries)=>{
                    entries.forEach(entry=>{
                        if(entry.isIntersecting){
                            const el = entry.target;
                            el.classList.add('in-view');
                            // keep observed state once visible
                            io.unobserve(el);
                        }
                    });
                }, { threshold: 0.32 });

                metricCards.forEach((el, idx)=>{
                    // stagger via inline transitionDelay for smoother entrance
                    el.style.transitionDelay = (idx * 140) + 'ms';
                    io.observe(el);
                });
            }

                /* FAQ accordion behaviors */
                const faqAccordion = document.querySelector('.faq-accordion');
                const faqItems = faqAccordion ? Array.from(faqAccordion.querySelectorAll('.faq-item')) : [];

                function closeAllFAQs(){
                    faqItems.forEach(item=>{
                        item.classList.remove('active');
                        const q = item.querySelector('.faq-question'); if(q) q.setAttribute('aria-expanded','false');
                        const a = item.querySelector('.faq-answer'); if(a){ a.setAttribute('aria-hidden','true'); a.style.maxHeight = null; }
                    });
                }

                function openFAQ(item){
                    if(!item) return;
                    closeAllFAQs();
                    item.classList.add('active');
                    const q = item.querySelector('.faq-question'); if(q) q.setAttribute('aria-expanded','true');
                    const a = item.querySelector('.faq-answer'); if(a){ a.setAttribute('aria-hidden','false'); a.style.maxHeight = a.scrollHeight + 'px'; }
                }

                function toggleFAQ(item){
                    if(item.classList.contains('active')){
                        item.classList.remove('active');
                        const q = item.querySelector('.faq-question'); if(q) q.setAttribute('aria-expanded','false');
                        const a = item.querySelector('.faq-answer'); if(a){ a.setAttribute('aria-hidden','true'); a.style.maxHeight = null; }
                    } else {
                        openFAQ(item);
                    }
                }

                if(faqItems.length){
                    // keyboard & click behavior
                    faqItems.forEach((item, idx)=>{
                        const q = item.querySelector('.faq-question');
                        const a = item.querySelector('.faq-answer');
                        if(!q || !a) return;

                        q.addEventListener('click', ()=> toggleFAQ(item));

                        q.addEventListener('keydown', (ev)=>{
                            if(ev.key === 'Enter' || ev.key === ' '){ ev.preventDefault(); toggleFAQ(item); }
                            else if(ev.key === 'ArrowDown'){
                                ev.preventDefault(); const next = faqItems[(idx+1) % faqItems.length]; next && next.querySelector('.faq-question').focus();
                            } else if(ev.key === 'ArrowUp'){
                                ev.preventDefault(); const prev = faqItems[(idx-1+faqItems.length) % faqItems.length]; prev && prev.querySelector('.faq-question').focus();
                            } else if(ev.key === 'Home'){
                                ev.preventDefault(); faqItems[0] && faqItems[0].querySelector('.faq-question').focus();
                            } else if(ev.key === 'End'){
                                ev.preventDefault(); faqItems[faqItems.length-1] && faqItems[faqItems.length-1].querySelector('.faq-question').focus();
                            } else if(ev.key === 'Escape'){
                                // close current
                                if(item.classList.contains('active')){ toggleFAQ(item); }
                            }
                        });
                    });

                    // Close FAQ if clicking outside the section
                    document.addEventListener('click', (ev)=>{
                        if(helpSection && helpSection.classList.contains('active')){
                            const clickedInsideHelp = helpSection.contains(ev.target);
                            const clickedOnHelpLink = Boolean(ev.target.closest('a[data-action="help"]'));
                            if(!clickedInsideHelp && !clickedOnHelpLink){
                                helpSection.classList.remove('active');
                                closeAllFAQs();
                                if(mainContentEl) mainContentEl.style.display = 'flex';
                                if(heroBriefEl) heroBriefEl.style.display = 'block';
                            }
                        }
                    });

                    // Open the first FAQ when the section is activated via URL hash or direct nav
                    if(window.location.hash === '#help' && helpSection){
                        helpSection.classList.add('active');
                        // keep FAQ items closed by default when arriving via URL hash
                        // scroll to the help section same as nav behavior
                        const headerEl = document.querySelector('.topbar') || document.querySelector('header');
                        const headerOffset = headerEl ? headerEl.offsetHeight + 12 : 24;
                        const rect = helpSection.getBoundingClientRect();
                        const targetY = window.scrollY + rect.top - headerOffset;
                        window.scrollTo({ top: Math.max(0,targetY), behavior: 'smooth' });
                    }
                }

        })();
    </script>

</body>
</html>
