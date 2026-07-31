<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Learn about USA International Experts, a global organization offering accredited professional certifications and training programs.">

    <title>Who We Are - USA International Experts</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #uiexAboutContact,
        #uiexAboutContact * {
            box-sizing: border-box;
        }

        #uiexAboutContact {
            --ac-bg: #ffffff;
            --ac-soft: #f7f7f8;
            --ac-card: #f4f4f5;
            --ac-border: #e6e7eb;
            --ac-text: #111114;
            --ac-muted: #73737c;
            --ac-muted-2: #9696a0;
            --ac-primary: #2563eb;
            --ac-primary-2: #1d4ed8;
            --ac-primary-soft: #eff6ff;
            --ac-success: #16a34a;

            width: 100%;
            background: #ffffff;
            color: var(--ac-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexAboutContact a {
            color: inherit;
        }

        #uiexAboutContact .ac-page-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexAboutContact .ac-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexAboutContact .ac-shape::before,
        #uiexAboutContact .ac-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
        }

        #uiexAboutContact .ac-shape::after {
            inset: 68px;
        }

        #uiexAboutContact .ac-shape-left {
            top: 30px;
            left: -145px;
        }

        #uiexAboutContact .ac-shape-right {
            top: 28px;
            right: -120px;
        }

        #uiexAboutContact .ac-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexAboutContact .ac-hero {
            padding: 88px 0 48px;
            text-align: center;
        }

        #uiexAboutContact .ac-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 0 0 18px;
            padding: 9px 14px;
            border-radius: 999px;
            background: #ffffff;
            border: 1.5px solid rgba(37, 99, 235, 0.28);
            color: var(--ac-primary);
            font-size: 11px;
            line-height: 1;
            font-weight: 850;
            letter-spacing: .8px;
            text-transform: uppercase;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.08);
        }

        #uiexAboutContact .ac-badge i {
            font-size: 11px;
        }

        #uiexAboutContact .ac-title-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 34px;
            isolation: isolate;
        }

        #uiexAboutContact .ac-question-mark {
            position: absolute;
            z-index: -1;
            right: -18px;
            top: 50%;
            transform: translateY(-52%) rotate(7deg);
            font-size: clamp(95px, 12vw, 165px);
            line-height: 1;
            font-weight: 900;
            color: rgba(37, 99, 235, 0.075);
            font-family: "Inter", Arial, sans-serif;
            pointer-events: none;
            user-select: none;
            text-shadow: 0 18px 45px rgba(37, 99, 235, 0.10);
        }

        #uiexAboutContact .ac-question-mark::after {
            content: "";
            position: absolute;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            right: 15px;
            bottom: 13px;
            background: rgba(37, 99, 235, 0.045);
            filter: blur(8px);
        }

        #uiexAboutContact .ac-title {
            position: relative;
            z-index: 2;
            margin: 0;
            color: var(--ac-text);
            font-size: clamp(36px, 5vw, 54px);
            line-height: 1.02;
            letter-spacing: -2.8px;
            font-weight: 850;
        }

        #uiexAboutContact .ac-title span {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: -2px;
        }

        #uiexAboutContact .ac-subtitle {
            max-width: 740px;
            margin: 14px auto 0;
            color: var(--ac-muted);
            font-size: 15px;
            line-height: 1.7;
            font-weight: 600;
        }

        #uiexAboutContact .ac-hero-pills {
            max-width: 760px;
            margin: 24px auto 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        #uiexAboutContact .ac-hero-pill {
            background: #ffffff;
            border: 1px solid #e6e7eb;
            border-radius: 999px;
            padding: 11px 12px;
            color: #222226;
            font-size: 12px;
            line-height: 1.2;
            font-weight: 750;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        #uiexAboutContact .ac-hero-pill i {
            color: var(--ac-primary);
            font-size: 11px;
        }

        #uiexAboutContact .ac-stats-section {
            padding: 0 0 26px;
            position: relative;
            z-index: 2;
        }

        #uiexAboutContact .ac-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        #uiexAboutContact .ac-stat-card {
            background: #ffffff;
            border: 1px solid rgba(17, 17, 20, 0.07);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 14px 35px rgba(17, 17, 20, 0.045);
            position: relative;
            overflow: hidden;
        }

        #uiexAboutContact .ac-stat-value {
            display: block;
            position: relative;
            color: var(--ac-primary);
            font-size: 28px;
            line-height: 1.05;
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 6px;
        }

        #uiexAboutContact .ac-stat-label {
            position: relative;
            margin: 0;
            color: var(--ac-muted);
            font-size: 12.5px;
            line-height: 1.55;
            font-weight: 600;
        }

        #uiexAboutContact .ac-content-section {
            padding: 26px 0 76px;
            position: relative;
            z-index: 2;
        }

        #uiexAboutContact .ac-content {
            display: grid;
            grid-template-columns: 520px 1fr;
            gap: 76px;
            align-items: start;
        }

        #uiexAboutContact .ac-main-card {
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 20px;
            padding: 28px;
            box-shadow: none;
            position: relative;
            overflow: hidden;
        }

        #uiexAboutContact .ac-kicker {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            color: var(--ac-primary);
            font-size: 11px;
            line-height: 1;
            font-weight: 850;
            text-transform: uppercase;
            letter-spacing: 1.4px;
        }

        #uiexAboutContact .ac-kicker::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 999px;
            background: var(--ac-primary);
        }

        #uiexAboutContact .ac-card-heading {
            position: relative;
            margin: 0 0 14px;
            color: var(--ac-text);
            font-size: 25px;
            line-height: 1.18;
            letter-spacing: -0.9px;
            font-weight: 850;
        }

        #uiexAboutContact .ac-card-text {
            position: relative;
            margin: 0;
            color: var(--ac-muted);
            font-size: 13.5px;
            line-height: 1.78;
            font-weight: 600;
        }

        #uiexAboutContact .ac-highlight {
            position: relative;
            margin-top: 18px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 16px;
            padding: 18px;
        }

        #uiexAboutContact .ac-highlight-title {
            margin: 0 0 7px;
            color: var(--ac-text);
            font-size: 14px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexAboutContact .ac-highlight-text {
            margin: 0;
            color: var(--ac-muted);
            font-size: 13px;
            line-height: 1.72;
            font-weight: 600;
        }

        #uiexAboutContact .ac-steps {
            position: relative;
            margin-top: 22px;
            display: grid;
            gap: 12px;
        }

        #uiexAboutContact .ac-step {
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            align-items: flex-start;
            gap: 13px;
            transition: border-color .22s ease, transform .22s ease, box-shadow .22s ease;
        }

        #uiexAboutContact .ac-step:hover {
            transform: translateY(-2px);
            border-color: rgba(37, 99, 235, 0.28);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.08);
        }

        #uiexAboutContact .ac-step-icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            background: #ffffff;
            border: 1.5px solid var(--ac-primary);
            color: var(--ac-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        #uiexAboutContact .ac-step-title {
            margin: 0 0 5px;
            color: var(--ac-text);
            font-size: 14px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexAboutContact .ac-step-text {
            margin: 0;
            color: var(--ac-muted);
            font-size: 12.8px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexAboutContact .ac-image-card {
            position: relative;
            margin-top: 20px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            padding: 10px;
            overflow: hidden;
        }

        #uiexAboutContact .ac-image-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
            border-radius: 14px;
            filter: saturate(.96) contrast(1.02);
        }

        #uiexAboutContact .ac-image-note {
            position: absolute;
            left: 22px;
            right: 22px;
            bottom: 22px;
            background: rgba(255,255,255,0.91);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.9);
            border-radius: 15px;
            padding: 13px;
            box-shadow: 0 14px 28px rgba(17,17,20,0.10);
        }

        #uiexAboutContact .ac-image-note-title {
            margin: 0;
            color: var(--ac-text);
            font-size: 13px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexAboutContact .ac-image-note-text {
            margin: 5px 0 0;
            color: var(--ac-muted);
            font-size: 11.5px;
            line-height: 1.55;
            font-weight: 600;
        }

        #uiexAboutContact .ac-side {
            padding-top: 24px;
        }

        #uiexAboutContact .ac-info-block {
            padding: 0 0 24px;
            margin: 0 0 24px;
            border-bottom: 1px solid #e8e9ee;
        }

        #uiexAboutContact .ac-info-block:last-child {
            margin-bottom: 0;
        }

        #uiexAboutContact .ac-info-title {
            margin: 0 0 7px;
            color: var(--ac-text);
            font-size: 16px;
            line-height: 1.25;
            letter-spacing: -0.35px;
            font-weight: 850;
        }

        #uiexAboutContact .ac-info-text {
            margin: 0;
            color: var(--ac-muted);
            font-size: 13px;
            line-height: 1.58;
            font-weight: 600;
        }

        #uiexAboutContact .ac-info-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 8px;
            color: #202024;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 3px;
            word-break: break-word;
        }

        #uiexAboutContact .ac-mini-card {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        #uiexAboutContact .ac-mini-icon {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: #ffffff;
            border: 2px solid var(--ac-primary);
            color: var(--ac-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-bottom: 14px;
        }

        #uiexAboutContact .ac-mini-title {
            position: relative;
            margin: 0 0 7px;
            color: var(--ac-text);
            font-size: 15px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexAboutContact .ac-mini-text {
            position: relative;
            margin: 0;
            color: var(--ac-muted);
            font-size: 13px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexAboutContact .ac-blue-card {
            margin-top: 18px;
            background: #ffffff;
            border: 2px solid var(--ac-primary);
            border-radius: 18px;
            padding: 20px;
            color: var(--ac-text);
            box-shadow: 0 14px 30px rgba(37,99,235,0.08);
        }

        #uiexAboutContact .ac-blue-title {
            margin: 0 0 8px;
            font-size: 15px;
            line-height: 1.35;
            font-weight: 850;
            color: var(--ac-text);
        }

        #uiexAboutContact .ac-blue-text {
            margin: 0 0 16px;
            color: var(--ac-muted);
            font-size: 12.8px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexAboutContact .ac-blue-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--ac-primary);
            font-size: 12.5px;
            font-weight: 850;
            text-decoration: none;
        }

        #uiexAboutContact .ac-values-section {
            padding: 0 0 76px;
            position: relative;
            z-index: 2;
        }

        #uiexAboutContact .ac-values-card {
            width: 100%;
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.045);
            border-radius: 24px;
            padding: 18px;
            overflow: hidden;
        }

        #uiexAboutContact .ac-values-top {
            padding: 8px 6px 18px;
            text-align: center;
        }

        #uiexAboutContact .ac-values-title {
            margin: 0;
            color: var(--ac-text);
            font-size: 18px;
            line-height: 1.25;
            letter-spacing: -0.4px;
            font-weight: 850;
        }

        #uiexAboutContact .ac-values-text {
            max-width: 610px;
            margin: 6px auto 0;
            color: var(--ac-muted);
            font-size: 13px;
            line-height: 1.6;
            font-weight: 600;
        }

        #uiexAboutContact .ac-values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        #uiexAboutContact .ac-value-item {
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            padding: 20px;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        #uiexAboutContact .ac-value-item:hover {
            transform: translateY(-3px);
            border-color: rgba(37,99,235,0.25);
            box-shadow: 0 16px 30px rgba(37,99,235,0.08);
        }

        #uiexAboutContact .ac-value-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: #ffffff;
            border: 1.5px solid var(--ac-primary);
            color: var(--ac-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            margin-bottom: 13px;
        }

        #uiexAboutContact .ac-value-title {
            margin: 0 0 7px;
            color: var(--ac-text);
            font-size: 14px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexAboutContact .ac-value-text {
            margin: 0;
            color: var(--ac-muted);
            font-size: 12.5px;
            line-height: 1.7;
            font-weight: 600;
        }

        #uiexAboutContact .ac-process-section {
            padding: 0 0 96px;
            position: relative;
            z-index: 2;
        }

        #uiexAboutContact .ac-process-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        #uiexAboutContact .ac-process-item {
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            padding: 18px;
        }

        #uiexAboutContact .ac-process-number {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: #eff6ff;
            color: var(--ac-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 12px;
        }

        #uiexAboutContact .ac-process-title {
            margin: 0 0 7px;
            color: var(--ac-text);
            font-size: 13.5px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexAboutContact .ac-process-text {
            margin: 0;
            color: var(--ac-muted);
            font-size: 12.3px;
            line-height: 1.65;
            font-weight: 600;
        }

        @media (max-width: 1024px) {
            #uiexAboutContact .ac-content {
                grid-template-columns: 1fr;
                gap: 42px;
                max-width: 720px;
                margin: 0 auto;
            }

            #uiexAboutContact .ac-side {
                padding-top: 0;
            }

            #uiexAboutContact .ac-values-grid,
            #uiexAboutContact .ac-stats-grid,
            #uiexAboutContact .ac-process-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            #uiexAboutContact .ac-container {
                padding: 0 16px;
            }

            #uiexAboutContact .ac-hero {
                padding: 62px 0 30px;
            }

            #uiexAboutContact .ac-title-wrap {
                padding: 5px 24px;
            }

            #uiexAboutContact .ac-question-mark {
                right: -10px;
                font-size: 108px;
                opacity: .9;
            }

            #uiexAboutContact .ac-title {
                font-size: 38px;
                letter-spacing: -2px;
            }

            #uiexAboutContact .ac-subtitle {
                font-size: 13px;
            }

            #uiexAboutContact .ac-hero-pills,
            #uiexAboutContact .ac-stats-grid,
            #uiexAboutContact .ac-values-grid,
            #uiexAboutContact .ac-process-grid {
                grid-template-columns: 1fr;
            }

            #uiexAboutContact .ac-content-section {
                padding: 18px 0 58px;
            }

            #uiexAboutContact .ac-main-card {
                padding: 22px;
                border-radius: 18px;
            }

            #uiexAboutContact .ac-card-heading {
                font-size: 21px;
            }

            #uiexAboutContact .ac-step {
                padding: 14px;
            }

            #uiexAboutContact .ac-image-card img {
                height: 245px;
            }

            #uiexAboutContact .ac-image-note {
                position: relative;
                left: auto;
                right: auto;
                bottom: auto;
                margin-top: 10px;
                background: #ffffff;
                box-shadow: none;
                border: 1px solid #dfe0e4;
            }

            #uiexAboutContact .ac-values-section {
                padding-bottom: 70px;
            }

            #uiexAboutContact .ac-values-card {
                padding: 14px;
                border-radius: 20px;
            }
        }

        @media (max-width: 420px) {
            #uiexAboutContact .ac-title {
                font-size: 34px;
            }

            #uiexAboutContact .ac-question-mark {
                right: -14px;
                font-size: 92px;
            }

            #uiexAboutContact .ac-card-heading {
                font-size: 19px;
            }

            #uiexAboutContact .ac-step {
                flex-direction: column;
            }

            #uiexAboutContact .ac-image-card img {
                height: 210px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main id="uiexAboutContact">
    <div class="ac-page-bg">
        <div class="ac-shape ac-shape-left"></div>
        <div class="ac-shape ac-shape-right"></div>
    </div>

    <section class="ac-hero">
        <div class="ac-container">
            
            <div class="ac-title-wrap">
                <div class="ac-question-mark">?</div>
                <h1 class="ac-title">Who we <span>are</span></h1>
            </div>

            <p class="ac-subtitle">
                USA International Experts Advancement is a professional training and certification institution
                built to support individuals, organizations and experts with structured learning,
                international standards, practical development and trusted digital verification.
            </p>

            <div class="ac-hero-pills">
                <div class="ac-hero-pill">
                    <i class="fa-solid fa-award"></i>
                    Certification
                </div>

                <div class="ac-hero-pill">
                    <i class="fa-solid fa-globe"></i>
                    Global approach
                </div>

                <div class="ac-hero-pill">
                    <i class="fa-solid fa-shield-halved"></i>
                    Trusted records
                </div>
            </div>
        </div>
    </section>

    <section class="ac-stats-section">
        <div class="ac-container">
            <div class="ac-stats-grid">
                <div class="ac-stat-card">
                    <span class="ac-stat-value">48h</span>
                    <p class="ac-stat-label">Average response time for applications and support requests.</p>
                </div>

                <div class="ac-stat-card">
                    <span class="ac-stat-value">25+</span>
                    <p class="ac-stat-label">International regions supported through a professional growth mindset.</p>
                </div>

                <div class="ac-stat-card">
                    <span class="ac-stat-value">100%</span>
                    <p class="ac-stat-label">Verification-focused records for certificates, experts and instructors.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="ac-content-section">
        <div class="ac-container">
            <div class="ac-content">

                <section class="ac-main-card">
                    <div class="ac-kicker">Our approach</div>

                    <h2 class="ac-card-heading">
                        Building strong foundations for long-term professional growth
                    </h2>

                    <p class="ac-card-text">
                        We focus on creating clear, scalable and professional development systems that support
                        growth, stability and performance. Our work combines structured learning, certification,
                        expert guidance and digital verification to help professionals build stronger credibility.
                    </p>

                    <div class="ac-highlight">
                        <h3 class="ac-highlight-title">Why our approach is different</h3>
                        <p class="ac-highlight-text">
                            We do not focus only on theoretical learning. We support professionals with a complete
                            development path: learning, assessment, verification, digital records and international positioning.
                        </p>
                    </div>

                    <div class="ac-steps">
                        <div class="ac-step">
                            <div class="ac-step-icon">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>

                            <div>
                                <h3 class="ac-step-title">Flexible solutions</h3>
                                <p class="ac-step-text">
                                    Our programs are designed for different professional levels and can support individual experts,
                                    business teams and education-focused organizations.
                                </p>
                            </div>
                        </div>

                        <div class="ac-step">
                            <div class="ac-step-icon">
                                <i class="fa-solid fa-user-tie"></i>
                            </div>

                            <div>
                                <h3 class="ac-step-title">Expert advice</h3>
                                <p class="ac-step-text">
                                    Participants and partners can receive structured support about certification, training direction,
                                    professional growth and documentation requirements.
                                </p>
                            </div>
                        </div>

                        <div class="ac-step">
                            <div class="ac-step-icon">
                                <i class="fa-solid fa-handshake"></i>
                            </div>

                            <div>
                                <h3 class="ac-step-title">Franchise support</h3>
                                <p class="ac-step-text">
                                    We provide opportunities for representation and collaboration in different countries for partners
                                    who want to promote professional education and certification standards.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="ac-image-card">
                        <img
                            src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80"
                            alt="Professional team"
                        >

                        <div class="ac-image-note">
                            <p class="ac-image-note-title">International education standards</p>
                            <p class="ac-image-note-text">
                                Professional development, certification and expert verification in one structured system.
                            </p>
                        </div>
                    </div>
                </section>

                <aside class="ac-side">
                    <div class="ac-info-block">
                        <h3 class="ac-info-title">Professional knowledge</h3>
                        <p class="ac-info-text">
                            We share practical and structured knowledge designed for real professional development.
                        </p>
                    </div>

                    <div class="ac-info-block">
                        <h3 class="ac-info-title">Certification standards</h3>
                        <p class="ac-info-text">
                            Our programs support participants with clear learning paths and verification-focused records.
                        </p>
                    </div>

                    <div class="ac-info-block">
                        <h3 class="ac-info-title">International support</h3>
                        <p class="ac-info-text">
                            We work with a global mindset and support experts, learners and partner organizations.
                        </p>
                        <a class="ac-info-link" href="mailto:info@usainternationalexperts.com">
                            info@usainternationalexperts.com
                        </a>
                    </div>

                    <div class="ac-mini-card">
                        <div class="ac-mini-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <h3 class="ac-mini-title">Trusted professional registry</h3>
                        <p class="ac-mini-text">
                            Our digital system helps verify certificates, instructors and expert profiles through clear records.
                        </p>
                    </div>

                    <div class="ac-blue-card">
                        <h3 class="ac-blue-title">Want to work with us?</h3>
                        <p class="ac-blue-text">
                            Contact our team for partnership, training programs, certification or representative opportunities.
                        </p>
                        <a href="/contact.php" class="ac-blue-link">
                            Contact support
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <section class="ac-values-section">
        <div class="ac-container">
            <div class="ac-values-card">
                <div class="ac-values-top">
                    <h3 class="ac-values-title">What we focus on</h3>
                    <p class="ac-values-text">
                        Our work is based on professional reliability, modern learning standards and long-term value for every participant.
                    </p>
                </div>

                <div class="ac-values-grid">
                    <div class="ac-value-item">
                        <div class="ac-value-icon">
                            <i class="fa-solid fa-award"></i>
                        </div>

                        <h3 class="ac-value-title">Accredited programs</h3>
                        <p class="ac-value-text">
                            Structured certification and training programs designed to help professionals improve competence and credibility.
                        </p>
                    </div>

                    <div class="ac-value-item">
                        <div class="ac-value-icon">
                            <i class="fa-solid fa-earth-americas"></i>
                        </div>

                        <h3 class="ac-value-title">Global perspective</h3>
                        <p class="ac-value-text">
                            International approach and support for learners, instructors, experts and organizations.
                        </p>
                    </div>

                    <div class="ac-value-item">
                        <div class="ac-value-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>

                        <h3 class="ac-value-title">Trusted verification</h3>
                        <p class="ac-value-text">
                            Digital verification structure for certificates, professional records and expert profiles.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ac-process-section">
        <div class="ac-container">
            <div class="ac-values-card">
                <div class="ac-values-top">
                    <h3 class="ac-values-title">How our system works</h3>
                    <p class="ac-values-text">
                        We keep the process simple, transparent and professional from the first application to final verification.
                    </p>
                </div>

                <div class="ac-process-grid">
                    <div class="ac-process-item">
                        <div class="ac-process-number">01</div>
                        <h3 class="ac-process-title">Application</h3>
                        <p class="ac-process-text">
                            Participants or partners submit their request through the official communication channels.
                        </p>
                    </div>

                    <div class="ac-process-item">
                        <div class="ac-process-number">02</div>
                        <h3 class="ac-process-title">Review</h3>
                        <p class="ac-process-text">
                            Our team reviews the information and provides professional direction or program details.
                        </p>
                    </div>

                    <div class="ac-process-item">
                        <div class="ac-process-number">03</div>
                        <h3 class="ac-process-title">Development</h3>
                        <p class="ac-process-text">
                            Training, assessment and certification steps are completed according to the selected path.
                        </p>
                    </div>

                    <div class="ac-process-item">
                        <div class="ac-process-number">04</div>
                        <h3 class="ac-process-title">Verification</h3>
                        <p class="ac-process-text">
                            Final records can be verified digitally through certificate, expert or instructor pages.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

</body>
</html>