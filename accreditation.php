<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Verify your certificate ID with USA International Experts and confirm the authenticity of your professional certification online.">

    <title>Accreditation | USA International Experts</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #uiexAccreditation,
        #uiexAccreditation * {
            box-sizing: border-box;
        }

        #uiexAccreditation {
            --ac-bg: #ffffff;
            --ac-soft: #f7f7f8;
            --ac-card: #f4f4f5;
            --ac-border: #e6e7eb;
            --ac-text: #111114;
            --ac-muted: #73737c;
            --ac-primary: #2563eb;
            --ac-primary-2: #1d4ed8;

            width: 100%;
            background: #ffffff;
            color: var(--ac-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexAccreditation .ac-page-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexAccreditation .ac-grid-bg {
            position: absolute;
            top: 0;
            left: 50%;
            width: 760px;
            height: 360px;
            transform: translateX(-50%);
            background-image:
                linear-gradient(to right, rgba(17,17,20,0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(17,17,20,0.035) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: linear-gradient(to bottom, black, transparent 88%);
            opacity: .75;
        }

        #uiexAccreditation .ac-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexAccreditation .ac-shape::before,
        #uiexAccreditation .ac-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
        }

        #uiexAccreditation .ac-shape::after {
            inset: 68px;
        }

        #uiexAccreditation .ac-shape-left {
            top: 30px;
            left: -145px;
        }

        #uiexAccreditation .ac-shape-right {
            top: 28px;
            right: -120px;
        }

        #uiexAccreditation .site-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexAccreditation .hero-outer {
            width: 100%;
            padding: 88px 0 48px;
            position: relative;
            overflow: visible;
            background: transparent;
            border-bottom: none;
            text-align: center;
        }

        #uiexAccreditation .geo-shape {
            display: none;
        }

        #uiexAccreditation .hero-section {
            max-width: 760px;
            margin: 0 auto;
            position: relative;
        }

        #uiexAccreditation .hero-section::before {
            content: "✓";
            position: absolute;
            z-index: -1;
            right: 28px;
            top: 50%;
            transform: translateY(-54%) rotate(7deg);
            font-size: clamp(92px, 12vw, 160px);
            line-height: 1;
            font-weight: 900;
            color: rgba(37, 99, 235, 0.075);
            pointer-events: none;
            user-select: none;
            text-shadow: 0 18px 45px rgba(37, 99, 235, 0.10);
        }

        #uiexAccreditation .hero-section h1 {
            margin: 0;
            color: var(--ac-text);
            font-size: clamp(36px, 5vw, 54px);
            line-height: 1.02;
            letter-spacing: -2.8px;
            font-weight: 850;
        }

        #uiexAccreditation .hero-section h1 span {
            display: inline-block;
            color: var(--ac-text);
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: -2px;
        }

        #uiexAccreditation .hero-section p {
            max-width: 720px;
            margin: 14px auto 0;
            color: var(--ac-muted);
            font-size: 15px;
            line-height: 1.7;
            font-weight: 600;
        }

        #uiexAccreditation .content-wrapper {
            padding: 26px 0 96px;
            position: relative;
            z-index: 2;
        }

        #uiexAccreditation .card {
            width: 100%;
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.045);
            border-radius: 24px;
            padding: 18px;
            overflow: hidden;
            box-shadow: none;
        }

        #uiexAccreditation .accreditation-text {
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 20px;
            padding: 28px;
            margin: 0 0 18px;
            color: var(--ac-muted);
            font-size: 13.5px;
            line-height: 1.78;
            font-weight: 600;
            max-width: 100%;
        }

        #uiexAccreditation .accreditation-text > div:first-child {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            margin-bottom: 18px !important;
        }

        #uiexAccreditation .accreditation-text i {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: #ffffff;
            border: 2px solid var(--ac-primary);
            color: var(--ac-primary) !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px !important;
            flex-shrink: 0;
        }

        #uiexAccreditation .accreditation-text h2 {
            margin: 0 !important;
            color: var(--ac-text);
            font-size: 25px !important;
            line-height: 1.18;
            letter-spacing: -0.9px !important;
            font-weight: 850 !important;
        }

        #uiexAccreditation .accreditation-text p {
            margin: 0;
            color: var(--ac-muted);
            font-size: 13.5px;
            line-height: 1.78;
            font-weight: 600;
        }

        #uiexAccreditation .accreditation-text p + p {
            margin-top: 20px;
        }

        #uiexAccreditation .accreditation-text strong {
            color: var(--ac-primary);
            font-weight: 850;
        }

        #uiexAccreditation .image-container {
            width: 100%;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 20px;
            padding: 22px;
            overflow: hidden;
            text-align: center;
            transition: transform .24s ease, box-shadow .24s ease, border-color .24s ease;
        }

        #uiexAccreditation .image-container:hover {
            transform: translateY(-4px);
            border-color: rgba(37, 99, 235, 0.25);
            box-shadow: 0 18px 36px rgba(37, 99, 235, 0.09);
        }

        #uiexAccreditation .accreditation-img {
            max-width: 58%;
            height: auto;
            border-radius: 14px;
            box-shadow: 0 18px 40px rgba(17, 17, 20, 0.12);
            transition: transform .35s ease;
        }

        #uiexAccreditation .image-container:hover .accreditation-img {
            transform: scale(1.015);
        }

        #uiexAccreditation .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .7s ease, transform .7s ease;
        }

        #uiexAccreditation .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1024px) {
            #uiexAccreditation .site-container {
                max-width: 760px;
            }

            #uiexAccreditation .accreditation-img {
                max-width: 72%;
            }
        }

        @media (max-width: 640px) {
            #uiexAccreditation .site-container {
                padding: 0 16px;
            }

            #uiexAccreditation .hero-outer {
                padding: 62px 0 30px;
            }

            #uiexAccreditation .hero-section::before {
                right: 10px;
                font-size: 108px;
                opacity: .9;
            }

            #uiexAccreditation .hero-section h1 {
                font-size: 38px;
                letter-spacing: -2px;
            }

            #uiexAccreditation .hero-section p {
                font-size: 13px;
            }

            #uiexAccreditation .content-wrapper {
                padding: 18px 0 70px;
            }

            #uiexAccreditation .card {
                padding: 14px;
                border-radius: 20px;
            }

            #uiexAccreditation .accreditation-text {
                padding: 22px;
                border-radius: 18px;
            }

            #uiexAccreditation .accreditation-text h2 {
                font-size: 21px !important;
            }

            #uiexAccreditation .image-container {
                padding: 12px;
                border-radius: 18px;
            }

            #uiexAccreditation .accreditation-img {
                max-width: 100%;
            }
        }

        @media (max-width: 420px) {
            #uiexAccreditation .hero-section h1 {
                font-size: 34px;
            }

            #uiexAccreditation .hero-section::before {
                right: -8px;
                font-size: 92px;
            }

            #uiexAccreditation .accreditation-text > div:first-child {
                align-items: flex-start !important;
            }

            #uiexAccreditation .accreditation-text h2 {
                font-size: 19px !important;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main id="uiexAccreditation">
    <div class="ac-page-bg">
        <div class="ac-grid-bg"></div>
        <div class="ac-shape ac-shape-left"></div>
        <div class="ac-shape ac-shape-right"></div>
    </div>

    <section class="hero-outer">
        <div class="geo-shape shape-1"></div>

        <div class="site-container">
            <header class="hero-section reveal">
                <h1>Our Global <br><span>Accreditation.</span></h1>
                <p>Commitment to excellence and international educational standards through world-class partnerships.</p>
            </header>
        </div>
    </section>

    <section class="site-container">
        <div class="content-wrapper">
            <div class="card reveal">
                <div class="accreditation-text">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 25px;">
                        <i class="fas fa-award" style="font-size: 32px; color: var(--brand-blue);"></i>
                        <h2 style="font-size: 26px; font-weight: 800; letter-spacing: -0.5px;">Official Recognition</h2>
                    </div>

                    <p style="margin-bottom: 20px;">
                        <strong>USA INTERNATIONAL EXPERTS ADVANCEMENT</strong> is officially accredited by the 
                        <strong>Westbridge CPD Institute</strong>. This prestigious accreditation confirms that our 
                        educational programs, management systems, and certification processes meet the rigorous 
                        international benchmarks for professional advancement and excellence.
                    </p>

                    <p>
                        This partnership ensures that our graduates receive credentials that are recognized 
                        and respected globally, providing them with a competitive edge in the international 
                        job market and ensuring the highest quality of professional development.
                    </p>
                </div>

                <div class="image-container">
                    <img src="images/accreditation.jpg" alt="Westbridge Institute Accreditation" class="accreditation-img">
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<script>
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll("#uiexAccreditation .reveal").forEach(function(el) {
        observer.observe(el);
    });
</script>

</body>
</html>