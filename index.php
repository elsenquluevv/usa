<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USA INTERNATIONAL EXPERTS ADVANCEMENT</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="/images/sitelogo.png">
    <style>
        :root {
            --navy: #0A1128;
            --blue: #0056B3;
            --red: #E63946;
            --white: #ffffff;
            --gray: #F8F9FA;
            --text-muted: #6B7280;
            --border: rgba(0, 0, 0, 0.08);
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--white); 
            color: var(--navy); 
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* --- Navigation & Hamburger --- */
        
        /* --- Hero Section --- */
        .hero {
            display: grid; grid-template-columns: 1fr 1fr;
            padding: 100px 8%; gap: 60px; align-items: center;
        }
        .hero h1 { font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 800; line-height: 1.1; margin-bottom: 25px; }
        .hero p { font-size: 1.1rem; color: var(--text-muted); margin-bottom: 35px; max-width: 500px; }
        
        .hero-btns { display: flex; gap: 15px; }
        .btn { padding: 18px 35px; font-weight: 700; border-radius: 4px; border: none; cursor: pointer; transition: var(--transition); text-decoration: none; display: inline-block; }
        .btn-blue { background: var(--blue); color: white; }
        .btn-outline { background: transparent; border: 2px solid var(--navy); color: var(--navy); }
        .btn:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        /* --- Services / Sectors (Steps Style) --- */
        .section-padding { padding: 100px 8%; background: var(--gray); }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h2 { font-size: 2.5rem; font-weight: 800; }

        .grid-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .step-card { 
            background: white; padding: 50px 40px; border-radius: 10px; 
            text-align: center; position: relative; border: 1px solid var(--border);
            transition: var(--transition);
        }
        .step-card:hover { transform: translateY(-10px); box-shadow: 0 30px 60px rgba(0,0,0,0.05); }
        .step-num { 
            width: 40px; height: 40px; background: var(--blue); color: white; 
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-weight: 800;
        }
        .step-card h3 { font-size: 1.5rem; margin-bottom: 15px; }
        .step-card p { color: var(--text-muted); font-size: 14px; }

        /* --- Featured Project (IDEO Style) --- */
        .featured-project { padding: 100px 8%; display: flex; gap: 60px; align-items: center; }
        .project-img { flex: 1; position: relative; }
        .project-img img { width: 100%; border-radius: 4px; box-shadow: 20px 20px 0 var(--blue); }
        .project-text { flex: 1; }
        .project-text h2 { font-size: 3rem; margin-bottom: 20px; font-weight: 800; }

        /* --- Newsletter (Dark Blue) --- */
        .newsletter {
            background: var(--navy); color: white; padding: 60px 8%;
            display: flex; justify-content: space-between; align-items: center; border-radius: 4px;
            margin: 0 8% 100px;
        }
        .newsletter h3 { font-size: 24px; font-weight: 700; }
        .input-group { display: flex; gap: 10px; }
        .input-group input { padding: 15px 20px; width: 350px; border-radius: 4px; border: none; }
        .input-group button { background: var(--blue); color: white; padding: 15px 30px; border: none; font-weight: 700; border-radius: 4px; cursor: pointer; }

        /* --- Footer (Solvior Dark) --- */
        footer { background: var(--navy); color: white; padding: 100px 8% 50px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 50px; }
        .footer-col h4 { font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: var(--blue); margin-bottom: 30px; }
        .footer-col ul { list-style: none; }
        .footer-col li { margin-bottom: 15px; opacity: 0.6; font-size: 14px; transition: 0.3s; cursor: pointer; }
        .footer-col li:hover { opacity: 1; color: var(--blue); padding-left: 5px; }

        /* --- Mobile Responsive --- */
        @media (max-width: 1024px) {
            .hero, .grid-steps, .featured-project, .footer-grid { grid-template-columns: 1fr; }
            .newsletter { flex-direction: column; gap: 30px; text-align: center; margin: 0 5% 60px; }
            .input-group { flex-direction: column; width: 100%; }
            .input-group input { width: 100%; }
            
            .hamburger { display: flex; }
            .hero { text-align: center; }
            .hero-btns { justify-content: center; }
            .project-img { order: -1; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
    <section class="hero-section">
    <div class="hero-overlay"></div>
    
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                USA International and <br> 
                Professional Specialization <br>
                Certification Organization
            </h1>

            <p class="hero-desc">
                An international education company offering modern specializations aligned with the American education system. Empower your career with global standards.
            </p>

            <div class="hero-btns">
                <a href="#" class="btn-custom">
                    <span class="btn-text">Get Started Now</span>
                    <span class="btn-circle">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="transform: rotate(-45deg);"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        .hero-section {
            position: relative;
            min-height: 500px; /* Şəkildəki hündürlük tərzində */
            display: flex;
            align-items: center;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-align: left; /* Yazılar tam soldan */
            color: #ffffff;
            padding: 80px 0;
            background-image: url('https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }

        /* Şəkildəki kimi yuxarıdan aşağıya tünd göy kölgə (overlay) */
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0, 40, 150, 0.9) 0%, rgba(0, 40, 150, 0.4) 100%);
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px; /* Sola yaxınlıq məsafəsi */
        }

        .hero-content {
            max-width: 800px;
        }

        .hero-title {
            font-size: clamp(1.8rem, 4vw, 3rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
            color: #ffffff;
        }

        .hero-desc {
            font-size: clamp(1rem, 1.5vw, 1.15rem);
            line-height: 1.6;
            margin-bottom: 35px;
            opacity: 0.9;
            max-width: 600px;
        }

        /* --- DÜYMƏ: SOLDAN SAĞA DOLMA --- */
        .btn-custom {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 6px 6px 6px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            color: #ffffff;
            background: transparent;
            border: 2px solid #ffffff;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            min-width: 220px;
            justify-content: space-between;
        }

        .btn-text, .btn-circle {
            position: relative;
            z-index: 5;
            transition: all 0.5s ease;
        }

        .btn-circle {
            width: 40px;
            height: 40px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0038a3; /* İkonun rəngi */
        }

        /* Soldan sağa dolan effekt */
        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            z-index: 2;
        }

        .btn-custom:hover::before {
            left: 0;
        }

        .btn-custom:hover .btn-text {
            color: #0038a3; /* Hoverdə yazı göy olur */
        }

        .btn-custom:hover .btn-circle {
            background: #0038a3; /* Dairə göy olur */
            color: #ffffff; /* İkon ağ olur */
        }

        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .hero-section { text-align: left; min-height: 400px; }
            .btn-custom { width: 100%; max-width: 260px; }
        }
    </style>
</section>
     <section class="certification-section">

    <!-- 🎨 BACKGROUND ELEMENTS -->
    <div class="bg-elements">
        <div class="geo-shape geo-1"></div>
        <div class="geo-shape geo-3"></div>
        <div class="geo-grid-lines"></div>
        <div class="geo-soft-glow glow-left"></div>
        <div class="geo-soft-glow glow-right"></div>
        <div class="geo-line-shape line-shape-left"></div>
        <div class="geo-line-shape line-shape-right"></div>
        <div class="floating-circle circle-1"></div>
        <div class="floating-circle circle-2"></div>
    </div>

    <div class="section-header">
        <h2 class="section-main-title">
            <span class="title-highlight-wrapper">
                <span class="title-highlight">Certificates and Programs</span>
                <span class="arrow-container">
                    <svg class="premium-curved-arrow" viewBox="0 0 80 80">
                        <path d="M10,10 Q40,10 40,60" class="arrow-path" stroke="#9D5355" stroke-width="4" fill="none" />
                        <path d="M30,50 L40,62 L50,50" class="arrow-head" stroke="#9D5355" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </span>
            <br>in Specified Specializations
        </h2>

        <p class="section-subtitle">
            Global education standards and professional accreditation for your career growth.
        </p>
    </div>

    <div class="cert-grid">
        <script>
            const certs = [
                { id: "01", tag: "PHRS™", title: "PHRS™ – Professional Human Resources Specialist", text: "Human Resources Management Professional Accreditation based on global standards.", img: "1522202176988-66273c2fd55f" },
                { id: "02", tag: "IRLP™", title: "IRLP™ – International Regulatory Law Professional", text: "Accredited certificate in accordance with professional and global standards in law.", img: "1552664730-d307ca884978" },
                { id: "03", tag: "IPML™", title: "IPML™ – International Professional in Management & Leadership", text: "Accredited certificate in management and administration according to professional standards.", img: "1515187029135-18ee286d815b", partner: true },
                { id: "04", tag: "GBAP™", title: "GBAP™ - Global Business Administration Professional", text: "Accredited certificate in MBA education according to professional and global standards.", img: "1517245386807-bb43f82c33c4" },
                { id: "05", tag: "GFAP™", title: "GFAP™ – Global Finance & Accounting Professional", text: "Accredited certificate in financial and accounting education according to global standards.", img: "1551434678-e076c223a692" },
                { id: "06", tag: "PMES™", title: "PMES™ – Project Management Excellence Specialist", text: "Accredited certificate in project management education according to global standards.", img: "1460925895917-afdab827c52f" },
                { id: "07", tag: "IITPS™", title: "IITPS™ – International IT Professional Specialist", text: "Accredited certificate in IT education according to professional and global standards.", img: "1518770660439-4636190af475" },
                { id: "08", tag: "INFRON™", title: "INFRON™ – International Engineering Professional", text: "Accredited certificate in engineering education according to global standards.", img: "1581094794329-c8112a89af12" },
                { id: "09", tag: "LOGIXA™", title: "LOGIXA™ – Logistics International Professional", text: "Accredited certificate in logistics education according to global standards.", img: "1586528116311-ad8dd3c8310d" },
                { id: "10", tag: "TRAVIX™", title: "TRAVIX™ – Travel Management Professional", text: "Accredited certificate in travel education according to global standards.", img: "1488646953014-85cb44e25828" },
                { id: "11", tag: "LINGUAIX™", title: "LINGUAIX™ – Language Teaching Professional", text: "Accredited certificate in language teaching education according to global standards.", img: "1543269865-cbf427effbad" },
                { id: "12", tag: "VERBIX™", title: "VERBIX™ – English Language Skills Professional", text: "Accredited certificate in English language education according to global standards.", img: "1503676260728-1c00da094a0b" }
            ];

            document.write(certs.map(c => `
                <div class="card-wrapper">
                    <div class="red-badge">${c.tag}</div>

                    <div class="modern-card-hz" style="background-image: url('https://images.unsplash.com/photo-${c.img}?q=80&w=900')">
                        <div class="card-inner-border"></div>
                        <div class="card-overlay-blue"></div>
                        <div class="card-soft-light"></div>

                        <div class="card-content-hz">
                            <div class="card-bottom-info">
                                <div class="card-mini-label">
                                    <span>${c.id}</span>
                                    <small>Professional Program</small>
                                </div>

                                <h3 class="hz-title">${c.title}</h3>
                                <p class="hz-text">${c.text}</p>

                                <a href="#" class="hz-btn-premium">
                                    <span>Apply now</span>
                                    <div class="btn-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `).join(''));
        </script>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        .certification-section {
            padding: 110px 4%;
            background: #f8faff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        .bg-elements {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .geo-grid-lines {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(to right, rgba(17, 17, 20, 0.038) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(17, 17, 20, 0.038) 1px, transparent 1px);
            background-size: 48px 48px;
            opacity: 0.72;
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 6%, black 94%, transparent 100%);
            mask-image: linear-gradient(to bottom, transparent 0%, black 6%, black 94%, transparent 100%);
        }

        .geo-grid-lines::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 12% 10%, rgba(34, 95, 181, 0.055), transparent 32%),
                radial-gradient(circle at 88% 78%, rgba(34, 95, 181, 0.045), transparent 34%);
            pointer-events: none;
        }

        .geo-soft-glow {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(18px);
            opacity: 0.7;
        }

        .glow-left {
            left: -180px;
            top: 18%;
            background: radial-gradient(circle, rgba(34, 95, 181, 0.08), transparent 68%);
        }

        .glow-right {
            right: -170px;
            bottom: 8%;
            background: radial-gradient(circle, rgba(34, 95, 181, 0.07), transparent 70%);
        }

        .geo-line-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.04);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        .geo-line-shape::before,
        .geo-line-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.04);
            border-radius: 999px;
        }

        .geo-line-shape::after {
            inset: 68px;
        }

        .line-shape-left {
            top: 35px;
            left: -160px;
        }

        .line-shape-right {
            top: 35px;
            right: -145px;
        }

        .title-highlight-wrapper {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            vertical-align: top;
        }

        .arrow-container {
            width: 60px;
            height: 60px;
            margin-top: 10px;
            filter: drop-shadow(0 10px 18px rgba(157, 83, 85, 0.18));
        }

        .premium-curved-arrow {
            width: 100%;
            height: 100%;
        }

        .arrow-path {
            stroke-dasharray: 110;
            stroke-dashoffset: 110;
            animation: arrowDraw 1.8s ease forwards;
        }

        .arrow-head {
            stroke-dasharray: 45;
            stroke-dashoffset: 45;
            animation: arrowDraw 1.4s ease .65s forwards;
        }

        @keyframes arrowDraw {
            to {
                stroke-dashoffset: 0;
            }
        }

        .section-header {
            text-align: center;
            margin-bottom: 74px;
            position: relative;
            z-index: 2;
        }

        .section-main-title {
            font-size: clamp(24px, 5vw, 42px);
            font-weight: 800;
            color: #1a1a1a;
            line-height: 1.3;
            letter-spacing: -0.9px;
            margin: 0;
        }

        .title-highlight {
            background: #225FB5;
            color: #fff;
            padding: 10px 28px;
            border-radius: 14px;
            display: inline-block;
            box-shadow:
                0 12px 24px rgba(34, 95, 181, 0.18),
                inset 0 1px 0 rgba(255,255,255,0.18);
        }

        .section-subtitle {
            color: #666;
            font-size: 17px;
            max-width: 650px;
            margin: 25px auto 0;
            line-height: 1.6;
            font-weight: 500;
        }

        .cert-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 38px 22px;
            max-width: 1520px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .card-wrapper {
            position: relative;
            min-width: 0;
            transform: translateY(0);
            transition: transform .32s ease;
        }

        .card-wrapper:hover {
            transform: translateY(-7px);
        }

        .modern-card-hz {
            position: relative;
            height: 245px;
            border-radius: 22px;
            background-size: cover;
            background-position: center;
            overflow: hidden;
            display: flex;
            border: 1px solid rgba(255,255,255,0.85);
            box-shadow:
                0 12px 30px rgba(0,0,0,0.055),
                0 26px 70px rgba(34, 95, 181, 0.09);
            transition:
                box-shadow .35s ease,
                border-color .35s ease,
                transform .35s ease,
                filter .35s ease;
            isolation: isolate;
        }

        .modern-card-hz::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 4;
            background: linear-gradient(
                120deg,
                transparent 0%,
                transparent 38%,
                rgba(255,255,255,0.24) 48%,
                transparent 58%,
                transparent 100%
            );
            transform: translateX(-130%);
            transition: transform .82s ease;
            pointer-events: none;
        }

        .modern-card-hz::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 0;
            background: inherit;
            background-size: cover;
            background-position: center;
            transform: scale(1);
            transition: transform .55s ease, filter .55s ease;
            filter: saturate(1.02) contrast(1.02);
        }

        .modern-card-hz:hover::before {
            transform: translateX(130%);
        }

        .modern-card-hz:hover::after {
            transform: scale(1.07);
            filter: saturate(1.12) contrast(1.06);
        }

        .modern-card-hz:hover {
            border-color: rgba(255, 255, 255, 0.98);
            box-shadow:
                0 20px 42px rgba(0,0,0,0.09),
                0 34px 78px rgba(34, 95, 181, 0.16);
        }

        .card-inner-border {
            position: absolute;
            inset: 9px;
            border: 1px solid rgba(255,255,255,0.22);
            border-radius: 17px;
            z-index: 5;
            pointer-events: none;
            opacity: .75;
            transition: opacity .3s ease, border-color .3s ease;
        }

        .modern-card-hz:hover .card-inner-border {
            opacity: 1;
            border-color: rgba(255,255,255,0.38);
        }

        .card-overlay-blue {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(0deg, rgba(16, 56, 120, 0.98) 0%, rgba(34, 95, 181, 0.72) 46%, rgba(34, 95, 181, 0.16) 100%);
            z-index: 1;
            transition: background .35s ease;
        }

        .modern-card-hz:hover .card-overlay-blue {
            background:
                linear-gradient(0deg, rgba(13, 47, 105, 0.99) 0%, rgba(34, 95, 181, 0.76) 48%, rgba(34, 95, 181, 0.20) 100%);
        }

        .card-soft-light {
            position: absolute;
            left: -20%;
            bottom: -35%;
            width: 70%;
            height: 70%;
            background: radial-gradient(circle, rgba(255,255,255,0.16), transparent 62%);
            z-index: 2;
            pointer-events: none;
            opacity: .75;
            transition: opacity .3s ease, transform .3s ease;
        }

        .modern-card-hz:hover .card-soft-light {
            opacity: .95;
            transform: scale(1.08);
        }

        .geo-shape,
        .geo-1,
        .geo-3 {
            display: none;
        }

        .red-badge {
            position: absolute;
            top: -13px;
            right: 20px;
            background: linear-gradient(135deg, #9D5355, #874446);
            color: white;
            padding: 6px 14px;
            font-weight: 800;
            font-size: 10px;
            border-radius: 9px;
            z-index: 10;
            text-transform: uppercase;
            letter-spacing: .35px;
            box-shadow:
                0 12px 22px rgba(157, 83, 85, 0.22),
                inset 0 1px 0 rgba(255,255,255,.22);
        }

        .card-content-hz {
            position: relative;
            z-index: 6;
            width: 100%;
            padding: 19px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .card-bottom-info {
            transform: translateY(0);
            transition: transform .32s ease;
        }

        .modern-card-hz:hover .card-bottom-info {
            transform: translateY(-4px);
        }

        .card-mini-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 9px;
            padding: 6px 9px;
            border-radius: 999px;
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(8px);
            width: fit-content;
        }

        .card-mini-label span {
            color: #ffffff;
            font-size: 10px;
            font-weight: 900;
            line-height: 1;
        }

        .card-mini-label small {
            color: rgba(255,255,255,0.78);
            font-size: 9px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: .2px;
        }

        .hz-title {
            font-size: 14.7px;
            font-weight: 750;
            margin: 0 0 7px;
            letter-spacing: -0.25px;
            line-height: 1.32;
            text-shadow: 0 10px 22px rgba(0,0,0,0.18);
        }

        .hz-text {
            font-size: 11.3px;
            opacity: 0.9;
            margin: 0 0 12px;
            line-height: 1.5;
            font-weight: 500;
            max-width: 100%;
        }

        .hz-btn-premium {
            display: inline-flex;
            align-items: center;
            background: #fff;
            color: #225FB5;
            text-decoration: none;
            font-weight: 850;
            font-size: 11.5px;
            padding: 8px 13px;
            border-radius: 999px;
            gap: 8px;
            transition:
                background .3s ease,
                color .3s ease,
                transform .3s ease,
                box-shadow .3s ease;
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
            width: fit-content;
        }

        .hz-btn-premium .btn-icon {
            width: 23px;
            height: 23px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(34, 95, 181, 0.08);
            transition:
                transform .3s ease,
                background .3s ease;
        }

        .hz-btn-premium .btn-icon svg {
            width: 13px;
            height: 13px;
        }

        .hz-btn-premium:hover {
            background: #225FB5;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(0,0,0,0.17);
        }

        .hz-btn-premium:hover .btn-icon {
            transform: translateX(4px);
            background: rgba(255,255,255,0.18);
        }

        .floating-circle {
            position: absolute;
            border: 2px solid rgba(34, 95, 181, 0.08);
            border-radius: 50%;
        }

        .circle-1 {
            width: 100px;
            height: 100px;
            top: 20%;
            left: 10%;
        }

        .circle-2 {
            width: 150px;
            height: 150px;
            bottom: 15%;
            right: 15%;
        }

        @media (max-width: 1200px) {
            .cert-grid {
                grid-template-columns: repeat(3, 1fr);
                max-width: 1120px;
                gap: 42px 28px;
            }

            .modern-card-hz {
                height: 265px;
            }

            .hz-title {
                font-size: 16px;
            }

            .hz-text {
                font-size: 12.2px;
            }
        }

        @media (max-width: 900px) {
            .cert-grid {
                grid-template-columns: repeat(2, 1fr);
                max-width: 760px;
            }

            .modern-card-hz {
                height: 275px;
            }
        }

        @media (max-width: 600px) {
            .certification-section {
                padding: 56px 15px;
                background: #ffffff;
            }

            .geo-grid-lines {
                background-size: 40px 40px;
                opacity: 0.5;
                -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 5%, black 95%, transparent 100%);
                mask-image: linear-gradient(to bottom, transparent 0%, black 5%, black 95%, transparent 100%);
            }

            .geo-line-shape {
                width: 300px;
                height: 160px;
            }

            .line-shape-left {
                left: -170px;
                top: 22px;
            }

            .line-shape-right {
                right: -170px;
                top: 22px;
            }
            
            .title-highlight-wrapper {
                flex-direction: row; 
                justify-content: center;
                gap: 8px;
                width: 100%;
                align-items: flex-start;
            }

            .arrow-container { 
                width: 45px; 
                height: 45px; 
                margin-top: 5px;
            }
            
            .section-main-title {
                font-size: 26px !important;
                text-align: center;
            }

            .title-highlight {
                padding: 8px 18px;
                font-size: 19px;
                border-radius: 12px;
            }

            .section-subtitle {
                font-size: 15px;
                padding: 0 10px;
                margin-top: 18px;
            }

            .cert-grid {
                grid-template-columns: 1fr;
                gap: 40px 0;
                max-width: 100%;
            }

            .card-wrapper:hover {
                transform: none;
            }

            .modern-card-hz {
                height: 248px;
                border-radius: 22px;
            }

            .card-inner-border {
                inset: 8px;
                border-radius: 17px;
            }

            .hz-title {
                font-size: 16px !important;
            }

            .hz-text {
                font-size: 12.5px !important;
                max-width: 100%;
            }

            .card-content-hz {
                padding: 18px;
            }

            .card-mini-label {
                padding: 6px 9px;
                margin-bottom: 10px;
            }

            .card-mini-label small {
                font-size: 9px;
            }

            .red-badge {
                top: -12px;
                right: 18px;
                font-size: 10px;
            }

            .hz-btn-premium {
                font-size: 12px;
                padding: 9px 16px;
            }

            .hz-btn-premium .btn-icon {
                width: 25px;
                height: 25px;
            }
        }
    </style>
</section>
      <section class="featured-project" style="padding: clamp(50px, 8%, 100px) 5%; background: #ffffff; display: flex; align-items: center; justify-content: center; gap: clamp(30px, 5vw, 60px); flex-wrap: wrap; font-family: 'Plus Jakarta Sans', sans-serif; max-width: 1400px; margin: 0 auto;">
    
    <div class="project-img-wrapper" style="flex: 1; min-width: min(100%, 450px); position: relative; height: auto; min-height: 400px; display: flex; align-items: flex-start;">
        <div class="main-img-container" style="width: 85%; height: 420px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <img src="images/photo.png" alt="Team Meeting" class="main-img" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>
        
        <div class="overlay-stat-card" style="position: absolute; bottom: 20px; right: 0; width: clamp(200px, 55%, 300px); height: 280px; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.15); background: #0A1128;">
            <img src="images/photo2.png" class="card-bg" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6;">
            <div class="stat-content" style="position: absolute; bottom: 25px; left: 25px; color: white; z-index: 5;">
                <h2 style="font-size: clamp(30px, 4vw, 42px); font-weight: 800; margin: 0;">8.5x</h2>
                <p style="font-size: 12px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px;">Faster growth</p>
            </div>
            <div class="stat-icon" style="position: absolute; bottom: 30px; right: 25px; opacity: 0.6; z-index: 5;">
                <i class="fas fa-chart-bar" style="font-size: 24px; color: white;"></i>
            </div>
            <div class="gradient-mask" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(10,17,40,0.8), transparent);"></div>
        </div>
    </div>

    <div class="project-text" style="flex: 1; min-width: min(100%, 400px);">
        <span class="badge" style="color: #0056B3; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px; display: block; margin-bottom: 15px;">[ ABOUT OUR COMPANY ]</span>
        <h2 class="section-title" style="font-size: clamp(22px, 3vw, 28px); font-weight: 800; color: #0A1128; line-height: 1.3; margin-bottom: 20px; letter-spacing: -0.5px;">Provide educational support to the development of specialties and professions according to the highest quality and modern standards and to be able to award the titles of quality indicators of companies</h2>
        <p class="section-desc" style="font-size: 15px; color: #6B7280; line-height: 1.7; margin-bottom: 35px;">
            Our mission is to obtain international standard certification in your specialty and profession and support your access to the global market. At the same time, it is to be able to provide your company with a global professional document, so that you can stand out from your competitors
        </p>

        <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px 20px; margin-bottom: 40px; border-top: 1px solid #f0f0f0; padding-top: 25px;">
            <div class="feature-item" style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0A1128;"><i class="fas fa-check" style="color: #0056B3; font-size: 13px;"></i> Training by highly experienced experts</div>
            <div class="feature-item" style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0A1128;"><i class="fas fa-check" style="color: #0056B3; font-size: 13px;"></i> Full professional education with modern methods</div>
            <div class="feature-item" style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0A1128;"><i class="fas fa-check" style="color: #0056B3; font-size: 13px;"></i> Expert document for your specialty</div>
            <div class="feature-item" style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0A1128;"><i class="fas fa-check" style="color: #0056B3; font-size: 13px;"></i> Quality programs at affordable rates</div>
            <div class="feature-item" style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0A1128;"><i class="fas fa-check" style="color: #0056B3; font-size: 13px;"></i> Global standard company promotion</div>
            <div class="feature-item" style="display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: #0A1128;"><i class="fas fa-check" style="color: #0056B3; font-size: 13px;"></i> Favorable cooperation opportunities</div>
        </div>

        <div class="cta-wrapper" style="display: flex; align-items: center; gap: 30px; flex-wrap: wrap;">
            <a href="about.php" class="primary-btn" style="background: #0A1128; color: white; padding: 16px 34px; border-radius: 50px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 12px; transition: all 0.3s ease;">
                <span style="background: #0056B3; color: white; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 9px;"><i class="fas fa-arrow-right"></i></span>
                Know more
            </a>
            
            <div class="avatar-stack" style="display: flex; align-items: center;">
                <img src="https://i.pravatar.cc/100?u=1" class="avatar" style="width: 44px; height: 44px; border-radius: 50%; border: 3px solid white; margin-right: -12px; object-fit: cover;">
                <img src="https://i.pravatar.cc/100?u=2" class="avatar" style="width: 44px; height: 44px; border-radius: 50%; border: 3px solid white; margin-right: -12px; object-fit: cover;">
                <img src="https://i.pravatar.cc/100?u=3" class="avatar" style="width: 44px; height: 44px; border-radius: 50%; border: 3px solid white; margin-right: -12px; object-fit: cover;">
                <div class="avatar-more" style="width: 44px; height: 44px; border-radius: 50%; border: 3px solid white; background: #0056B3; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; margin-right: 0;">+</div>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 1024px) {
            .featured-project { flex-direction: column !important; }
            .project-img-wrapper { width: 100% !important; margin-bottom: 60px; }
            .main-img-container { width: 100% !important; height: 350px !important; }
            .overlay-stat-card { width: 70% !important; right: 5% !important; bottom: -40px !important; }
        }
        @media (max-width: 480px) {
            .overlay-stat-card { width: 85% !important; height: 220px !important; }
            .cta-wrapper { justify-content: center; }
            .primary-btn { width: 100%; justify-content: center; }
        }
        .primary-btn:hover { background: #0056B3 !important; transform: translateY(-3px); }
    </style>
</section>

<section class="faq-section" style="padding: 60px 5%; background: #ffffff; font-family: 'Plus Jakarta Sans', sans-serif; overflow: hidden;">
    <div class="container" style="max-width: 1300px; margin: 0 auto; display: flex; gap: 40px; align-items: flex-start; flex-wrap: wrap;">
        
        <div class="faq-questions" style="flex: 1.4; min-width: 300px; width: 100%;">
            <div style="margin-bottom: 40px;">
                <span style="color: #007bff; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 12px; display: block; margin-bottom: 10px;">Support Center</span>
                <h2 style="font-size: clamp(1.8rem, 5vw, 2.8rem); font-weight: 800; color: #0A1128; margin: 0; line-height: 1.2; letter-spacing: -0.5px;">Common questions <br>& answers</h2>
                <p style="color: #64748b; margin-top: 15px; font-size: 16px; max-width: 500px; line-height: 1.6;">Find everything you need to know about our certification programs and professional standards.</p>
            </div>

            <div class="accordion">
                <div class="faq-item">
                    <input type="checkbox" id="faq1" class="faq-check">
                    <label for="faq1" class="faq-label">
                        <span class="faq-title">01. How can we benefit from educational programs?</span>
                        <div class="faq-icon"><span class="line-h"></span><span class="line-v"></span></div>
                    </label>
                    <div class="faq-content"><div class="content-inner"><p>You can apply to local educational centers that cooperate with us to take advantage of educational programs and international certificates.</p></div></div>
                </div>

                <div class="faq-item">
                    <input type="checkbox" id="faq2" class="faq-check">
                    <label for="faq2" class="faq-label">
                        <span class="faq-title">02. What is the validity period of our certificates?</span>
                        <div class="faq-icon"><span class="line-h"></span><span class="line-v"></span></div>
                    </label>
                    <div class="faq-content"><div class="content-inner"><p>The process varies by program and major. The validity period is at least 2 years, at most 5 years. For more information, please check with your local partner institution.</p></div></div>
                </div>

                <div class="faq-item">
                    <input type="checkbox" id="faq3" class="faq-check">
                    <label for="faq3" class="faq-label">
                        <span class="faq-title">03. What advantages do American certificates provide?</span>
                        <div class="faq-icon"><span class="line-h"></span><span class="line-v"></span></div>
                    </label>
                    <div class="faq-content"><div class="content-inner"><p>Being certified by a leading American global education entity gives you a significant competitive edge in the global job market and validates your expertise internationally.</p></div></div>
                </div>

                <div class="faq-item" style="border-bottom: 1px solid #edf2f7;">
                    <input type="checkbox" id="faq4" class="faq-check">
                    <label for="faq4" class="faq-label">
                        <span class="faq-title">04. How to get a professional expert title for our company?</span>
                        <div class="faq-icon"><span class="line-h"></span><span class="line-v"></span></div>
                    </label>
                    <div class="faq-content"><div class="content-inner"><p>Apply to our official partner companies. They will assess your compliance with international standards and forward your details for official expert company certification.</p></div></div>
                </div>
            </div>
        </div>

        <div class="faq-visual">
            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=800&q=80" class="side-img">
            <div class="img-overlay"></div>
            
            <div class="img-text">
                <h2 style="color: white; font-size: clamp(22px, 3vw, 28px); font-weight: 800; line-height: 1.2; margin: 0;">Empowering your <br>career globally</h2>
                
            </div>

            <div class="pulse-button">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </div>
        </div>
    </div>

    <style>
        /* Base styles */
        .faq-item { border-top: 1px solid #edf2f7; transition: all 0.3s ease; width: 100%; }
        .faq-check { display: none; }
        .faq-label { display: flex; justify-content: space-between; align-items: center; padding: 25px 0; cursor: pointer; user-select: none; }
        .faq-title { font-size: 17px; font-weight: 700; color: #1a202c; transition: 0.3s; padding-right: 15px; }
        .faq-icon { position: relative; width: 36px; height: 36px; background: #f7fafc; border-radius: 10px; flex-shrink: 0; transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .line-h, .line-v { position: absolute; background: #0A1128; border-radius: 2px; transition: 0.3s ease; }
        .line-h { width: 14px; height: 2px; top: 17px; left: 11px; }
        .line-v { width: 2px; height: 14px; top: 11px; left: 17px; }
        .faq-content { max-height: 0; overflow: hidden; transition: all 0.4s ease-in-out; opacity: 0; }
        .content-inner { padding-bottom: 25px; }
        .content-inner p { font-size: 15px; color: #718096; line-height: 1.7; margin: 0; }

        /* Visual Container */
        .faq-visual { flex: 1; min-width: 320px; position: relative; border-radius: 24px; overflow: hidden; height: 500px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); width: 100%; }
        .side-img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .img-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(10, 17, 40, 0.8) 0%, rgba(10, 17, 40, 0.2) 100%); }
        .img-text { position: absolute; top: 40px; left: 30px; right: 30px; }
        .pulse-button { position: absolute; bottom: 30px; right: 30px; width: 60px; height: 60px; background: #007bff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; animation: pulse 2s infinite; }

        /* Active States */
        .faq-check:checked + .faq-label .faq-title { color: #007bff; }
        .faq-check:checked + .faq-label .faq-icon { background: #007bff; transform: rotate(135deg); }
        .faq-check:checked + .faq-label .line-h, .faq-check:checked + .faq-label .line-v { background: white; }
        .faq-check:checked ~ .faq-content { max-height: 400px; opacity: 1; }

        /* Keyframes */
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.6); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 12px rgba(0, 123, 255, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
        }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .container { gap: 50px; flex-direction: column; }
            .faq-questions { order: 1; }
            .faq-visual { order: 2; height: 400px; min-height: 400px; }
        }

        @media (max-width: 640px) {
            .faq-section { padding: 40px 20px; }
            .faq-title { font-size: 15px; }
            .faq-icon { width: 32px; height: 32px; border-radius: 8px; }
            .line-h { width: 12px; left: 10px; top: 15px; }
            .line-v { height: 12px; left: 15px; top: 10px; }
            .faq-visual { height: 320px; min-height: 320px; border-radius: 20px; }
            .img-text { top: 25px; left: 20px; }
        }
    </style>

    <script>
        document.querySelectorAll('.faq-check').forEach(check => {
            check.addEventListener('change', function() {
                if (this.checked) {
                    document.querySelectorAll('.faq-check').forEach(other => {
                        if (other !== this) other.checked = false;
                    });
                }
            });
        });
    </script>
</section>
    </main>

     <?php include 'footer.php'; ?>

</body>
</html>