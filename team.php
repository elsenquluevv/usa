<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Meet the expert team behind USA International Experts Advancement.">

    <title>Our Team | USA International Experts</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #preloader {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity .45s ease, visibility .45s ease;
        }

        #preloader.preloader-hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 3px solid #e6e7eb;
            border-top-color: #2563eb;
            animation: teamLoaderSpin .8s linear infinite;
        }

        @keyframes teamLoaderSpin {
            to {
                transform: rotate(360deg);
            }
        }

        #uiexTeamPage,
        #uiexTeamPage * {
            box-sizing: border-box;
        }

        #uiexTeamPage {
            --tp-bg: #ffffff;
            --tp-soft: #f7f7f8;
            --tp-card: #f4f4f5;
            --tp-border: #e6e7eb;
            --tp-text: #111114;
            --tp-muted: #73737c;
            --tp-primary: #2563eb;
            --tp-primary-2: #1d4ed8;

            width: 100%;
            background: #ffffff;
            color: var(--tp-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexTeamPage a {
            color: inherit;
        }

        #uiexTeamPage .tp-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexTeamPage .tp-grid-bg {
            position: absolute;
            top: 0;
            left: 50%;
            width: 720px;
            height: 330px;
            transform: translateX(-50%);
            background-image:
                linear-gradient(to right, rgba(17,17,20,0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(17,17,20,0.045) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: linear-gradient(to bottom, black, transparent 88%);
            opacity: .7;
        }

        #uiexTeamPage .tp-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexTeamPage .tp-shape::before,
        #uiexTeamPage .tp-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
        }

        #uiexTeamPage .tp-shape::after {
            inset: 68px;
        }

        #uiexTeamPage .tp-shape-left {
            top: 40px;
            left: -165px;
        }

        #uiexTeamPage .tp-shape-right {
            top: 40px;
            right: -150px;
        }

        #uiexTeamPage .tp-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexTeamPage .tp-hero {
            padding: 88px 0 48px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        #uiexTeamPage .tp-title {
            margin: 0;
            color: var(--tp-text);
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.02;
            letter-spacing: -3px;
            font-weight: 780;
        }

        #uiexTeamPage .tp-title span {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: -2px;
        }

        #uiexTeamPage .tp-subtitle {
            max-width: 560px;
            margin: 16px auto 0;
            color: var(--tp-muted);
            font-size: 15px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexTeamPage .tp-actions {
            margin-top: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        #uiexTeamPage .tp-btn {
            height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            line-height: 1;
            font-weight: 850;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: .22s ease;
        }

        #uiexTeamPage .tp-btn-demo {
            background: #ffffff;
            border: 1px solid #dfe0e4;
            color: #202024;
        }

        #uiexTeamPage .tp-btn-demo:hover {
            border-color: rgba(37,99,235,.35);
            color: var(--tp-primary);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(17,17,20,.08);
        }

        #uiexTeamPage .tp-btn-primary {
            background: var(--tp-primary);
            border: 1px solid var(--tp-primary);
            color: #ffffff;
            box-shadow: 0 12px 24px rgba(37,99,235,.18);
        }

        #uiexTeamPage .tp-btn-primary:hover {
            background: var(--tp-primary-2);
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(37,99,235,.24);
        }

        #uiexTeamPage .tp-slider-section {
            padding: 22px 0 70px;
            position: relative;
            z-index: 2;
        }

        #uiexTeamPage .tp-slider-mask {
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        #uiexTeamPage .tp-slider-mask::before,
        #uiexTeamPage .tp-slider-mask::after {
            content: "";
            position: absolute;
            top: 0;
            width: 130px;
            height: 100%;
            z-index: 3;
            pointer-events: none;
        }

        #uiexTeamPage .tp-slider-mask::before {
            left: 0;
            background: linear-gradient(to right, #ffffff, transparent);
        }

        #uiexTeamPage .tp-slider-mask::after {
            right: 0;
            background: linear-gradient(to left, #ffffff, transparent);
        }

        #uiexTeamPage .tp-slider-track {
            display: flex;
            gap: 24px;
            width: max-content;
            animation: teamMoveLeft 28s linear infinite;
        }

        #uiexTeamPage .tp-slider-mask:hover .tp-slider-track {
            animation-play-state: paused;
        }

        @keyframes teamMoveLeft {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        #uiexTeamPage .tp-member {
            width: 280px;
            flex: 0 0 280px;
            position: relative;
        }

        #uiexTeamPage .tp-photo {
            width: 100%;
            height: 340px;
            background: #f1f1f2;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
        }

        #uiexTeamPage .tp-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: grayscale(100%);
            transition: transform .45s ease, filter .45s ease;
        }

        #uiexTeamPage .tp-member:hover .tp-photo img {
            filter: grayscale(0%);
            transform: scale(1.055);
        }

        #uiexTeamPage .tp-info {
            position: absolute;
            left: 20px;
            right: 20px;
            bottom: 18px;
            background: rgba(255,255,255,.93);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 2px;
            padding: 15px 16px;
            box-shadow: 0 16px 30px rgba(17,17,20,.08);
        }

        #uiexTeamPage .tp-name {
            margin: 0 0 5px;
            color: #111114;
            font-size: 15px;
            line-height: 1.25;
            font-weight: 850;
            letter-spacing: -.25px;
        }

        #uiexTeamPage .tp-role {
            margin: 0;
            color: var(--tp-muted);
            font-size: 12px;
            line-height: 1.35;
            font-weight: 600;
        }

        #uiexTeamPage .tp-quote-section {
            padding: 0 0 88px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        #uiexTeamPage .tp-quote {
            max-width: 760px;
            margin: 0 auto;
            color: #111114;
            font-size: clamp(19px, 2.3vw, 25px);
            line-height: 1.48;
            letter-spacing: -.55px;
            font-weight: 800;
        }

        #uiexTeamPage .tp-author {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        #uiexTeamPage .tp-author img {
            width: 44px;
            height: 44px;
            border-radius: 999px;
            object-fit: cover;
            filter: grayscale(100%);
        }

        #uiexTeamPage .tp-author strong {
            color: #111114;
            font-size: 12px;
            line-height: 1;
            font-weight: 850;
        }

        #uiexTeamPage .tp-author span {
            color: var(--tp-muted);
            font-size: 11px;
            line-height: 1;
            font-weight: 600;
        }

        #uiexTeamPage .tp-author a {
            color: #111114;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        @media (max-width: 1024px) {
            #uiexTeamPage .tp-member {
                width: 250px;
                flex-basis: 250px;
            }

            #uiexTeamPage .tp-photo {
                height: 315px;
            }
        }

        @media (max-width: 768px) {
            #uiexTeamPage .tp-container {
                padding: 0 18px;
            }

            #uiexTeamPage .tp-hero {
                padding: 64px 0 34px;
            }

            #uiexTeamPage .tp-title {
                font-size: 40px;
                letter-spacing: -2px;
            }

            #uiexTeamPage .tp-subtitle {
                font-size: 13.5px;
            }

            #uiexTeamPage .tp-slider-section {
                padding: 18px 0 56px;
            }

            #uiexTeamPage .tp-slider-mask::before,
            #uiexTeamPage .tp-slider-mask::after {
                width: 55px;
            }

            #uiexTeamPage .tp-slider-track {
                gap: 18px;
                animation-duration: 24s;
            }

            #uiexTeamPage .tp-member {
                width: 220px;
                flex-basis: 220px;
            }

            #uiexTeamPage .tp-photo {
                height: 285px;
            }

            #uiexTeamPage .tp-info {
                left: 12px;
                right: 12px;
                bottom: 12px;
                padding: 13px 14px;
            }

            #uiexTeamPage .tp-quote-section {
                padding-bottom: 68px;
            }
        }

        @media (max-width: 480px) {
            #uiexTeamPage .tp-container {
                padding: 0 14px;
            }

            #uiexTeamPage .tp-hero {
                padding: 52px 0 28px;
            }

            #uiexTeamPage .tp-title {
                font-size: 32px;
                letter-spacing: -1.4px;
            }

            #uiexTeamPage .tp-subtitle {
                font-size: 12.8px;
                line-height: 1.6;
            }

            #uiexTeamPage .tp-actions {
                gap: 10px;
            }

            #uiexTeamPage .tp-btn {
                height: 40px;
                padding: 0 15px;
                font-size: 12px;
            }

            #uiexTeamPage .tp-member {
                width: 190px;
                flex-basis: 190px;
            }

            #uiexTeamPage .tp-photo {
                height: 250px;
            }

            #uiexTeamPage .tp-name {
                font-size: 13px;
            }

            #uiexTeamPage .tp-role {
                font-size: 11px;
            }

            #uiexTeamPage .tp-quote {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

<div id="preloader">
    <span class="loader"></span>
</div>

<?php include 'header.php'; ?>

<main id="uiexTeamPage">
    <div class="tp-bg">
        <div class="tp-grid-bg"></div>
        <div class="tp-shape tp-shape-left"></div>
        <div class="tp-shape tp-shape-right"></div>
    </div>

    <section class="tp-hero">
        <div class="tp-container">
            <h1 class="tp-title">Meet <span>our</span> beautiful team</h1>

            <p class="tp-subtitle">
                Our philosophy is simple; hire great people and give them the resources and support to do their best work.
            </p>

        </div>
    </section>

    <section class="tp-slider-section">
        <div class="tp-slider-mask">
            <div class="tp-slider-track">

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=700&q=80" alt="Ella Wilson">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Ella Wilson</h3>
                        <p class="tp-role">Student Gateway Support</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=700&q=80" alt="Olive Nacelle">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Olive Nacelle</h3>
                        <p class="tp-role">VP of Customer Success</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=700&q=80" alt="Sophie Chamberlain">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Sophie Chamberlain</h3>
                        <p class="tp-role">Specialized Support</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=700&q=80" alt="Jessica Dobrev">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Jessica Dobrev</h3>
                        <p class="tp-role">Payments Support</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=700&q=80" alt="Orlando Diggs">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Orlando Diggs</h3>
                        <p class="tp-role">Customer Success Lead</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=700&q=80" alt="Amelie Laurent">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Amelie Laurent</h3>
                        <p class="tp-role">Professional Advisor</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=700&q=80" alt="Daniel Harris">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Daniel Harris</h3>
                        <p class="tp-role">Strategic Manager</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80" alt="Mia Anderson">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Mia Anderson</h3>
                        <p class="tp-role">Executive Director</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=700&q=80" alt="Ella Wilson">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Ella Wilson</h3>
                        <p class="tp-role">Student Gateway Support</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=700&q=80" alt="Olive Nacelle">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Olive Nacelle</h3>
                        <p class="tp-role">VP of Customer Success</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=700&q=80" alt="Sophie Chamberlain">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Sophie Chamberlain</h3>
                        <p class="tp-role">Specialized Support</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=700&q=80" alt="Jessica Dobrev">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Jessica Dobrev</h3>
                        <p class="tp-role">Payments Support</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=700&q=80" alt="Orlando Diggs">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Orlando Diggs</h3>
                        <p class="tp-role">Customer Success Lead</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=700&q=80" alt="Amelie Laurent">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Amelie Laurent</h3>
                        <p class="tp-role">Professional Advisor</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=700&q=80" alt="Daniel Harris">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Daniel Harris</h3>
                        <p class="tp-role">Strategic Manager</p>
                    </div>
                </article>

                <article class="tp-member">
                    <div class="tp-photo">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80" alt="Mia Anderson">
                    </div>
                    <div class="tp-info">
                        <h3 class="tp-name">Mia Anderson</h3>
                        <p class="tp-role">Executive Director</p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <section class="tp-quote-section">
        <div class="tp-container">
            <p class="tp-quote">
                We’ve been blown away by the support from our team. We suggested an improvement to our professional system and they implemented it in a few days.
            </p>

            <div class="tp-author">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80" alt="Amelie Laurent">
                <strong>Amelie Laurent</strong>
                <span>CTO, <a href="#">Beyond Systems</a></span>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<script>
    window.addEventListener("load", function() {
        const preloader = document.getElementById("preloader");

        if (preloader) {
            preloader.classList.add("preloader-hidden");

            setTimeout(function() {
                preloader.style.display = "none";
            }, 500);
        }
    });
</script>

</body>
</html>