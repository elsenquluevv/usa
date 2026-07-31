<?php
include 'config.php';

$instructor = null;

if (isset($_GET['slug']) && !empty($_GET['slug'])) {
    $slug = trim($_GET['slug']);

    $stmt = $pdo->prepare("SELECT * FROM instructors WHERE profile_slug = ? AND status='active' LIMIT 1");
    $stmt->execute([$slug]);
    $instructor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$instructor) {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

$profileImage = !empty($instructor['profile_image']) ? '/' . ltrim($instructor['profile_image'], '/') : '/images/default-profile.png';
$fullName = htmlspecialchars($instructor['full_name'] ?? '');
$specialty = htmlspecialchars($instructor['specialty'] ?? '');
$createdAt = !empty($instructor['created_at']) ? date('M Y', strtotime($instructor['created_at'])) : 'Official Registry';
$credentialLevel = !empty($instructor['credential_level']) ? htmlspecialchars($instructor['credential_level']) : 'Accredited Expert';
$experience = !empty($instructor['experience']) ? htmlspecialchars($instructor['experience']) : 'Professional';
$country = !empty($instructor['country']) ? htmlspecialchars($instructor['country']) : 'International';
$instructorCode = !empty($instructor['instructor_code']) ? htmlspecialchars($instructor['instructor_code']) : '-';
$expiryText = !empty($instructor['credential_expiry_date'])
    ? 'Valid until ' . date('M d, Y', strtotime($instructor['credential_expiry_date']))
    : 'No Expiry (Lifetime)';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="<?= $fullName ?> verified instructor profile.">

    <title><?= $fullName ?> - Verified Profile</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #uiexInstructorProfile,
        #uiexInstructorProfile * {
            box-sizing: border-box;
        }

        #uiexInstructorProfile {
            --ip-bg: #ffffff;
            --ip-soft: #f7f7f8;
            --ip-card: #f4f4f5;
            --ip-border: #e6e7eb;
            --ip-text: #111114;
            --ip-muted: #73737c;
            --ip-muted-2: #9696a0;
            --ip-primary: #2563eb;
            --ip-primary-2: #1d4ed8;
            --ip-primary-soft: #eff6ff;
            --ip-success: #16a34a;
            --ip-shadow: 0 18px 45px rgba(17, 17, 20, 0.06);
            --ip-shadow-hover: 0 24px 60px rgba(37, 99, 235, 0.12);

            width: 100%;
            max-width: 100%;
            background: #ffffff;
            color: var(--ip-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexInstructorProfile a {
            color: inherit;
        }

        #uiexInstructorProfile .ip-page-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexInstructorProfile .ip-shape {
            position: absolute;
            width: 360px;
            height: 190px;
            border: 1px solid rgba(17, 17, 20, 0.03);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexInstructorProfile .ip-shape::before,
        #uiexInstructorProfile .ip-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.03);
            border-radius: 999px;
        }

        #uiexInstructorProfile .ip-shape::after {
            inset: 66px;
        }

        #uiexInstructorProfile .ip-shape-left {
            top: 28px;
            left: -150px;
        }

        #uiexInstructorProfile .ip-shape-right {
            top: 26px;
            right: -130px;
        }

        #uiexInstructorProfile .ip-container {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorProfile .ip-hero {
            padding: 72px 0 38px;
            text-align: center;
        }

        #uiexInstructorProfile .ip-title {
            margin: 0;
            color: var(--ip-text);
            font-size: clamp(30px, 4.2vw, 44px);
            line-height: 1.06;
            letter-spacing: -1.8px;
            font-weight: 820;
        }

        #uiexInstructorProfile .ip-title span {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: -1.4px;
        }

        #uiexInstructorProfile .ip-subtitle {
            max-width: 560px;
            margin: 12px auto 0;
            color: var(--ip-muted);
            font-size: 14px;
            line-height: 1.65;
            font-weight: 550;
        }

        #uiexInstructorProfile .ip-profile-section {
            padding: 22px 0 72px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorProfile .ip-profile-card {
            width: 100%;
            background:
                linear-gradient(135deg, rgba(255,255,255,0.95), rgba(247,247,248,0.92)),
                #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.06);
            border-radius: 26px;
            padding: 16px;
            box-shadow: var(--ip-shadow);
            position: relative;
            overflow: hidden;
        }

        #uiexInstructorProfile .ip-profile-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 8% 10%, rgba(37, 99, 235, 0.12), transparent 28%),
                radial-gradient(circle at 95% 80%, rgba(37, 99, 235, 0.08), transparent 26%);
            pointer-events: none;
        }

        #uiexInstructorProfile .ip-profile-inner {
            position: relative;
            z-index: 2;
            background: rgba(255,255,255,0.78);
            border: 1px solid rgba(255,255,255,0.9);
            border-radius: 22px;
            padding: 24px;
        }

        #uiexInstructorProfile .ip-profile-layout {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 32px;
            align-items: center;
        }

        #uiexInstructorProfile .ip-image-card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 22px;
            padding: 10px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 16px 35px rgba(17,17,20,0.07);
        }

        #uiexInstructorProfile .ip-image-card::before {
            content: "";
            position: absolute;
            inset: -1px;
            background:
                linear-gradient(135deg, rgba(37, 99, 235, 0.18), transparent 38%),
                radial-gradient(circle at 80% 85%, rgba(37, 99, 235, 0.09), transparent 35%);
            pointer-events: none;
        }

        #uiexInstructorProfile .ip-image {
            width: 100%;
            aspect-ratio: 1 / 1.08;
            object-fit: cover;
            display: block;
            border-radius: 18px;
            position: relative;
            z-index: 2;
            background: #f7f7f8;
        }

        #uiexInstructorProfile .ip-verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            color: var(--ip-primary);
            border: 1.5px solid rgba(37, 99, 235, 0.75);
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 11px;
            line-height: 1;
            font-weight: 800;
            margin-bottom: 16px;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.08);
        }

        #uiexInstructorProfile .ip-verified-badge i {
            font-size: 11px;
        }

        #uiexInstructorProfile .ip-name {
            margin: 0;
            color: var(--ip-text);
            font-size: clamp(28px, 4vw, 42px);
            line-height: 1.08;
            letter-spacing: -1.7px;
            font-weight: 850;
            word-break: break-word;
        }

        #uiexInstructorProfile .ip-specialty {
            display: inline-block;
            margin: 12px 0 0;
            color: var(--ip-primary);
            font-size: 14px;
            line-height: 1.45;
            font-weight: 750;
            letter-spacing: -0.15px;
        }

        #uiexInstructorProfile .ip-member {
            margin: 7px 0 0;
            color: var(--ip-muted);
            font-size: 12.5px;
            line-height: 1.6;
            font-weight: 550;
        }

        #uiexInstructorProfile .ip-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        #uiexInstructorProfile .ip-action-btn {
            height: 44px;
            padding: 0 18px;
            border: 1.5px solid var(--ip-primary);
            border-radius: 999px;
            background: #ffffff;
            color: var(--ip-primary);
            text-decoration: none;
            font-size: 12.5px;
            line-height: 1;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: .22s ease;
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.08);
        }

        #uiexInstructorProfile .ip-action-btn i {
            font-size: 11px;
        }

        #uiexInstructorProfile .ip-action-btn:hover {
            background: var(--ip-primary);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 14px 26px rgba(37, 99, 235, 0.16);
        }

        #uiexInstructorProfile .ip-info-section {
            padding: 0 0 72px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorProfile .ip-info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        #uiexInstructorProfile .ip-info-card {
            min-width: 0;
            background: transparent;
            border: none;
            border-radius: 22px;
            padding: 1px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 35px rgba(17, 17, 20, 0.045);
            transition: transform .22s ease, box-shadow .22s ease;
        }

        #uiexInstructorProfile .ip-info-card::before {
            content: "";
            position: absolute;
            inset: -45%;
            background: conic-gradient(
                from 0deg,
                transparent 0deg,
                transparent 82deg,
                rgba(37, 99, 235, 0.95) 92deg,
                rgba(37, 99, 235, 0.95) 104deg,
                transparent 116deg,
                transparent 360deg
            );
            animation: ipBorderSpin 4.5s linear infinite;
            opacity: .95;
        }

        #uiexInstructorProfile .ip-info-card::after {
            content: "";
            position: absolute;
            inset: 1px;
            border-radius: 21px;
            background:
                linear-gradient(180deg, #ffffff 0%, #fbfbfc 100%);
            z-index: 1;
        }

        #uiexInstructorProfile .ip-info-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--ip-shadow-hover);
        }

        #uiexInstructorProfile .ip-info-card:hover::before {
            animation-duration: 2.8s;
        }

        @keyframes ipBorderSpin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        #uiexInstructorProfile .ip-info-content {
            position: relative;
            z-index: 2;
            padding: 18px;
            min-height: 100%;
        }

        #uiexInstructorProfile .ip-info-content::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 100% 0%, rgba(37, 99, 235, 0.07), transparent 34%);
            opacity: 0;
            transition: opacity .22s ease;
            pointer-events: none;
            border-radius: 20px;
        }

        #uiexInstructorProfile .ip-info-card:hover .ip-info-content::before {
            opacity: 1;
        }

        #uiexInstructorProfile .ip-info-icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            background: #eff6ff;
            border: 1px solid rgba(37, 99, 235, 0.18);
            color: var(--ip-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            margin-bottom: 13px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorProfile .ip-info-label {
            margin: 0 0 6px;
            color: #222226;
            font-size: 10px;
            line-height: 1.2;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .55px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorProfile .ip-info-value {
            margin: 0;
            color: var(--ip-text);
            font-size: 13px;
            line-height: 1.55;
            font-weight: 700;
            word-break: break-word;
            overflow-wrap: anywhere;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorProfile .ip-info-value.success {
            color: #067647;
        }

        #uiexInstructorProfile .ip-statement-section {
            padding: 0 0 82px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorProfile .ip-statement-card {
            background:
                linear-gradient(135deg, rgba(255,255,255,0.96), rgba(247,247,248,0.95)),
                #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.06);
            border-radius: 26px;
            padding: 16px;
            box-shadow: var(--ip-shadow);
            position: relative;
            overflow: hidden;
        }

        #uiexInstructorProfile .ip-statement-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 4% 10%, rgba(37, 99, 235, 0.10), transparent 24%),
                radial-gradient(circle at 95% 95%, rgba(37, 99, 235, 0.07), transparent 28%);
            pointer-events: none;
        }

        #uiexInstructorProfile .ip-statement-inner {
            position: relative;
            z-index: 2;
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(255,255,255,0.95);
            border-radius: 20px;
            padding: 24px;
        }

        #uiexInstructorProfile .ip-statement-top {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
        }

        #uiexInstructorProfile .ip-statement-icon {
            width: 36px;
            height: 36px;
            border-radius: 13px;
            background: #eff6ff;
            border: 1px solid rgba(37, 99, 235, 0.18);
            color: var(--ip-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        #uiexInstructorProfile .ip-statement-title {
            margin: 0;
            color: var(--ip-text);
            font-size: 16px;
            line-height: 1.3;
            letter-spacing: -0.25px;
            font-weight: 850;
        }

        #uiexInstructorProfile .ip-statement-subtitle {
            margin: 4px 0 0;
            color: var(--ip-muted);
            font-size: 12.5px;
            line-height: 1.55;
            font-weight: 550;
        }

        #uiexInstructorProfile .ip-statement-text {
            margin: 0;
            color: #555560;
            font-size: 13.5px;
            line-height: 1.8;
            font-weight: 550;
        }

        #uiexInstructorProfile .ip-statement-text strong {
            color: var(--ip-text);
            font-weight: 800;
        }

        @media (max-width: 1024px) {
            #uiexInstructorProfile .ip-profile-layout {
                grid-template-columns: 210px 1fr;
                gap: 28px;
            }

            #uiexInstructorProfile .ip-info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            #uiexInstructorProfile .ip-container {
                max-width: 100%;
                padding: 0 18px;
            }

            #uiexInstructorProfile .ip-hero {
                padding: 58px 0 28px;
            }

            #uiexInstructorProfile .ip-title {
                font-size: 36px;
                line-height: 1.05;
                letter-spacing: -1.7px;
            }

            #uiexInstructorProfile .ip-subtitle {
                max-width: 96%;
                font-size: 13.5px;
                line-height: 1.65;
            }

            #uiexInstructorProfile .ip-profile-section {
                padding: 16px 0 58px;
            }

            #uiexInstructorProfile .ip-profile-card {
                padding: 14px;
                border-radius: 24px;
            }

            #uiexInstructorProfile .ip-profile-inner {
                padding: 20px;
                border-radius: 20px;
            }

            #uiexInstructorProfile .ip-profile-layout {
                grid-template-columns: 1fr;
                gap: 20px;
                text-align: center;
            }

            #uiexInstructorProfile .ip-image-card {
                max-width: 210px;
                margin: 0 auto;
            }

            #uiexInstructorProfile .ip-name {
                font-size: 34px;
                letter-spacing: -1.5px;
            }

            #uiexInstructorProfile .ip-actions {
                justify-content: center;
            }

            #uiexInstructorProfile .ip-info-section {
                padding-bottom: 58px;
            }

            #uiexInstructorProfile .ip-info-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            #uiexInstructorProfile .ip-info-content {
                padding: 18px;
            }

            #uiexInstructorProfile .ip-statement-section {
                padding-bottom: 62px;
            }

            #uiexInstructorProfile .ip-statement-card {
                padding: 14px;
                border-radius: 24px;
            }

            #uiexInstructorProfile .ip-statement-inner {
                padding: 20px;
                border-radius: 18px;
            }
        }

        @media (max-width: 480px) {
            #uiexInstructorProfile .ip-container {
                padding: 0 14px;
            }

            #uiexInstructorProfile .ip-hero {
                padding: 46px 0 24px;
            }

            #uiexInstructorProfile .ip-title {
                font-size: 30px;
                line-height: 1.07;
                letter-spacing: -1.3px;
            }

            #uiexInstructorProfile .ip-title span {
                letter-spacing: -0.9px;
            }

            #uiexInstructorProfile .ip-subtitle {
                font-size: 12.5px;
                line-height: 1.6;
                margin-top: 10px;
            }

            #uiexInstructorProfile .ip-profile-section {
                padding: 10px 0 48px;
            }

            #uiexInstructorProfile .ip-profile-card {
                padding: 12px;
                border-radius: 22px;
            }

            #uiexInstructorProfile .ip-profile-inner {
                padding: 16px;
                border-radius: 18px;
            }

            #uiexInstructorProfile .ip-image-card {
                max-width: 180px;
                border-radius: 17px;
                padding: 9px;
            }

            #uiexInstructorProfile .ip-image {
                border-radius: 14px;
            }

            #uiexInstructorProfile .ip-verified-badge {
                font-size: 10px;
                padding: 7px 10px;
                margin-bottom: 14px;
            }

            #uiexInstructorProfile .ip-name {
                font-size: 27px;
                letter-spacing: -1.1px;
            }

            #uiexInstructorProfile .ip-specialty {
                font-size: 13px;
            }

            #uiexInstructorProfile .ip-member {
                font-size: 12px;
            }

            #uiexInstructorProfile .ip-actions {
                width: 100%;
                margin-top: 18px;
            }

            #uiexInstructorProfile .ip-action-btn {
                width: 100%;
                height: 43px;
                font-size: 12px;
            }

            #uiexInstructorProfile .ip-info-section {
                padding-bottom: 48px;
            }

            #uiexInstructorProfile .ip-info-card {
                border-radius: 18px;
            }

            #uiexInstructorProfile .ip-info-card::after {
                border-radius: 17px;
            }

            #uiexInstructorProfile .ip-info-content {
                padding: 16px;
            }

            #uiexInstructorProfile .ip-info-icon {
                width: 32px;
                height: 32px;
                border-radius: 11px;
                font-size: 11px;
            }

            #uiexInstructorProfile .ip-info-label {
                font-size: 9.5px;
            }

            #uiexInstructorProfile .ip-info-value {
                font-size: 12.5px;
            }

            #uiexInstructorProfile .ip-statement-section {
                padding-bottom: 50px;
            }

            #uiexInstructorProfile .ip-statement-card {
                padding: 12px;
                border-radius: 22px;
            }

            #uiexInstructorProfile .ip-statement-inner {
                padding: 17px;
                border-radius: 16px;
            }

            #uiexInstructorProfile .ip-statement-top {
                gap: 10px;
            }

            #uiexInstructorProfile .ip-statement-icon {
                width: 32px;
                height: 32px;
                border-radius: 11px;
                font-size: 11px;
            }

            #uiexInstructorProfile .ip-statement-title {
                font-size: 15px;
            }

            #uiexInstructorProfile .ip-statement-subtitle,
            #uiexInstructorProfile .ip-statement-text {
                font-size: 12.5px;
            }
        }

        @media (max-width: 360px) {
            #uiexInstructorProfile .ip-container {
                padding: 0 12px;
            }

            #uiexInstructorProfile .ip-title {
                font-size: 28px;
                letter-spacing: -1px;
            }

            #uiexInstructorProfile .ip-profile-inner,
            #uiexInstructorProfile .ip-info-content,
            #uiexInstructorProfile .ip-statement-inner {
                padding: 15px;
            }

            #uiexInstructorProfile .ip-name {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main id="uiexInstructorProfile">
    <div class="ip-page-bg">
        <div class="ip-shape ip-shape-left"></div>
        <div class="ip-shape ip-shape-right"></div>
    </div>

    <section class="ip-hero">
        <div class="ip-container">
            <h1 class="ip-title">Verified <span>&amp;</span> expert profile</h1>
            <p class="ip-subtitle">
                Official digital profile for verified instructors, international experts and professional trainers.
            </p>
        </div>
    </section>

    <section class="ip-profile-section">
        <div class="ip-container">
            <div class="ip-profile-card">
                <div class="ip-profile-inner">
                    <div class="ip-profile-layout">
                        <div class="ip-image-card">
                            <img 
                                src="<?= htmlspecialchars($profileImage) ?>" 
                                class="ip-image" 
                                alt="<?= $fullName ?>"
                                onerror="this.onerror=null;this.src='/images/default-profile.png';"
                            >
                        </div>

                        <div class="ip-profile-content">
                            <div class="ip-verified-badge">
                                <i class="fa-solid fa-circle-check"></i>
                                Official Verified Expert
                            </div>

                            <h2 class="ip-name"><?= $fullName ?></h2>

                            <span class="ip-specialty"><?= $specialty ?></span>

                            <p class="ip-member">
                                Global Member since <?= htmlspecialchars($createdAt) ?>
                            </p>

                            <div class="ip-actions">
                                <a href="/certificate.php" class="ip-action-btn">
                                    Verify certificate
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                                <a href="mailto:info@usainternationalexperts.com" class="ip-action-btn">
                                    Contact support
                                    <i class="fa-solid fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ip-info-section">
        <div class="ip-container">
            <div class="ip-info-grid">

                <div class="ip-info-card">
                    <div class="ip-info-content">
                        <div class="ip-info-icon">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <p class="ip-info-label">Registration ID</p>
                        <p class="ip-info-value"><?= $instructorCode ?></p>
                    </div>
                </div>

                <div class="ip-info-card">
                    <div class="ip-info-content">
                        <div class="ip-info-icon">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <p class="ip-info-label">Credential Level</p>
                        <p class="ip-info-value"><?= $credentialLevel ?></p>
                    </div>
                </div>

                <div class="ip-info-card">
                    <div class="ip-info-content">
                        <div class="ip-info-icon">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <p class="ip-info-label">Experience</p>
                        <p class="ip-info-value"><?= $experience ?></p>
                    </div>
                </div>

                <div class="ip-info-card">
                    <div class="ip-info-content">
                        <div class="ip-info-icon">
                            <i class="fa-solid fa-earth-americas"></i>
                        </div>
                        <p class="ip-info-label">Country</p>
                        <p class="ip-info-value"><?= $country ?></p>
                    </div>
                </div>

                <div class="ip-info-card">
                    <div class="ip-info-content">
                        <div class="ip-info-icon">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <p class="ip-info-label">Validity Period</p>
                        <p class="ip-info-value"><?= htmlspecialchars($expiryText) ?></p>
                    </div>
                </div>

                <div class="ip-info-card">
                    <div class="ip-info-content">
                        <div class="ip-info-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <p class="ip-info-label">Current Status</p>
                        <p class="ip-info-value success">Verified & Active</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="ip-statement-section">
        <div class="ip-container">
            <div class="ip-statement-card">
                <div class="ip-statement-inner">
                    <div class="ip-statement-top">
                        <div class="ip-statement-icon">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>

                        <div>
                            <h3 class="ip-statement-title">Verification statement</h3>
                            <p class="ip-statement-subtitle">
                                Official confirmation issued through the digital expert registry.
                            </p>
                        </div>
                    </div>

                    <p class="ip-statement-text">
                        This digital record confirms that 
                        <strong><?= $fullName ?></strong> 
                        is a recognized international expert. Currently holding the 
                        <strong><?= $credentialLevel ?></strong> 
                        accreditation in 
                        <strong><?= $specialty ?></strong>, 
                        they have demonstrated sustained excellence over 
                        <strong><?= $experience ?></strong> 
                        of professional activity.
                        <br><br>
                        As a verified member in 
                        <strong><?= $country ?></strong>, 
                        this expert remains in good standing and adheres to all global compliance frameworks and professional ethical standards.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

</body>
</html>