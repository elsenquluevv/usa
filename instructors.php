<?php 
require_once 'config/db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['get_instructor'])) {
    header('Content-Type: application/json');

    try {
        $code = trim($_POST['instructor_code'] ?? '');

        $query = "SELECT id, full_name, specialty, profile_image, profile_slug 
                  FROM instructors 
                  WHERE instructor_code = :code 
                  LIMIT 1";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'code' => $code
        ]);

        $instructor = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => !!$instructor,
            'data' => $instructor
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false
        ]);
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Verify instructor credentials issued by USA International Experts Advancement.">

    <title>Instructor Verification | USA International Experts</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #uiexInstructorVerify,
        #uiexInstructorVerify * {
            box-sizing: border-box;
        }

        #uiexInstructorVerify {
            --iv-bg: #ffffff;
            --iv-soft: #f7f7f8;
            --iv-card: #f4f4f5;
            --iv-border: #e6e7eb;
            --iv-text: #111114;
            --iv-muted: #73737c;
            --iv-muted-2: #9696a0;
            --iv-primary: #2563eb;
            --iv-primary-2: #1d4ed8;
            --iv-primary-soft: #eff6ff;
            --iv-success: #16a34a;
            --iv-error: #dc2626;

            width: 100%;
            max-width: 100%;
            background: #ffffff;
            color: var(--iv-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexInstructorVerify a {
            color: inherit;
        }

        #uiexInstructorVerify .iv-page-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexInstructorVerify .iv-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexInstructorVerify .iv-shape::before,
        #uiexInstructorVerify .iv-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
        }

        #uiexInstructorVerify .iv-shape::after {
            inset: 68px;
        }

        #uiexInstructorVerify .iv-shape-left {
            top: 30px;
            left: -145px;
        }

        #uiexInstructorVerify .iv-shape-right {
            top: 28px;
            right: -120px;
        }

        #uiexInstructorVerify .iv-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorVerify .iv-hero {
            padding: 88px 0 48px;
            text-align: center;
        }

        #uiexInstructorVerify .iv-title {
            margin: 0;
            color: var(--iv-text);
            font-size: clamp(36px, 5vw, 54px);
            line-height: 1.02;
            letter-spacing: -2.8px;
            font-weight: 850;
        }

        #uiexInstructorVerify .iv-title span {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: -2px;
        }

        #uiexInstructorVerify .iv-subtitle {
            max-width: 620px;
            margin: 14px auto 0;
            color: var(--iv-muted);
            font-size: 15px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexInstructorVerify .iv-main-section {
            padding: 26px 0 96px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorVerify .iv-layout {
            display: grid;
            grid-template-columns: 480px 1fr;
            gap: 88px;
            align-items: start;
        }

        #uiexInstructorVerify .iv-card {
            width: 100%;
            min-width: 0;
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 20px;
            padding: 28px;
            box-shadow: none;
        }

        #uiexInstructorVerify .iv-card-heading {
            margin: 0 0 8px;
            color: var(--iv-text);
            font-size: 17px;
            line-height: 1.3;
            letter-spacing: -0.3px;
            font-weight: 800;
        }

        #uiexInstructorVerify .iv-card-text {
            margin: 0 0 22px;
            color: var(--iv-muted);
            font-size: 13px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexInstructorVerify .iv-field {
            margin-bottom: 17px;
        }

        #uiexInstructorVerify .iv-label {
            display: block;
            margin: 0 0 7px;
            color: #222226;
            font-size: 12px;
            line-height: 1.2;
            font-weight: 750;
        }

        #uiexInstructorVerify .iv-control {
            width: 100%;
            max-width: 100%;
            height: 48px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 8px;
            outline: none;
            padding: 0 14px;
            color: var(--iv-text);
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        #uiexInstructorVerify .iv-control::placeholder {
            color: #a4a4ad;
            font-weight: 500;
        }

        #uiexInstructorVerify .iv-control:focus {
            border-color: var(--iv-primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        #uiexInstructorVerify .iv-submit {
            width: 100%;
            min-width: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: all 0.2s ease-in;
            position: relative;
            overflow: hidden;
            z-index: 1;
            color: #090909;
            padding: 0.7em 1.7em;
            cursor: pointer;
            font-family: inherit;
            font-size: 18px;
            font-weight: 700;
            border-radius: 0.5em;
            background: #e8e8e8;
            border: 1px solid #e8e8e8;
            box-shadow: 6px 6px 12px #c5c5c5, -6px -6px 12px #ffffff;
        }

        #uiexInstructorVerify .iv-submit i {
            font-size: 15px;
            transition: transform 0.2s ease-in;
        }

        #uiexInstructorVerify .iv-submit:active {
            color: #666;
            box-shadow: inset 4px 4px 12px #c5c5c5, inset -4px -4px 12px #ffffff;
        }

        #uiexInstructorVerify .iv-submit::before {
            content: "";
            position: absolute;
            left: 50%;
            transform: translateX(-50%) scaleY(1) scaleX(1.25);
            top: 100%;
            width: 140%;
            height: 180%;
            background-color: rgba(0, 0, 0, 0.05);
            border-radius: 50%;
            display: block;
            transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
            z-index: -1;
        }

        #uiexInstructorVerify .iv-submit::after {
            content: "";
            position: absolute;
            left: 55%;
            transform: translateX(-50%) scaleY(1) scaleX(1.45);
            top: 180%;
            width: 160%;
            height: 190%;
            background-color: #009087;
            border-radius: 50%;
            display: block;
            transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
            z-index: -1;
        }

        #uiexInstructorVerify .iv-submit:hover {
            color: #ffffff;
            border: 1px solid #009087;
        }

        #uiexInstructorVerify .iv-submit:hover::before {
            top: -35%;
            background-color: #009087;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        #uiexInstructorVerify .iv-submit:hover::after {
            top: -45%;
            background-color: #009087;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        #uiexInstructorVerify .iv-submit:hover i {
            transform: translateX(3px);
        }

        #uiexInstructorVerify .iv-submit:disabled {
            cursor: not-allowed;
            opacity: .72;
        }

        #uiexInstructorVerify .iv-alert {
            display: none;
            align-items: flex-start;
            gap: 10px;
            margin-top: 18px;
            padding: 14px 15px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 700;
        }

        #uiexInstructorVerify .iv-alert-error {
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }

        #uiexInstructorVerify .iv-result {
            display: none;
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            overflow: hidden;
            width: 100%;
            max-width: 100%;
        }

        #uiexInstructorVerify .iv-result-top {
            padding: 20px 22px;
            border-bottom: 1px solid #e8e9ee;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        #uiexInstructorVerify .iv-result-title {
            margin: 0;
            color: var(--iv-text);
            font-size: 15px;
            line-height: 1.35;
            font-weight: 850;
            letter-spacing: -0.25px;
        }

        #uiexInstructorVerify .iv-result-subtitle {
            margin: 4px 0 0;
            color: var(--iv-muted);
            font-size: 12px;
            line-height: 1.5;
            font-weight: 600;
        }

        #uiexInstructorVerify .iv-profile {
            display: grid;
            grid-template-columns: 78px 1fr;
            gap: 16px;
            align-items: center;
            padding: 22px;
        }

        #uiexInstructorVerify .iv-profile-img {
            width: 78px;
            height: 78px;
            border-radius: 18px;
            object-fit: cover;
            border: 3px solid #ffffff;
            background: #f7f7f8;
            box-shadow: 0 12px 24px rgba(17,17,20,0.08);
        }

        #uiexInstructorVerify .iv-profile-name {
            margin: 0 0 6px;
            color: var(--iv-text);
            font-size: 18px;
            line-height: 1.25;
            font-weight: 900;
            letter-spacing: -0.45px;
            word-break: break-word;
        }

        #uiexInstructorVerify .iv-profile-spec {
            margin: 0;
            color: var(--iv-muted);
            font-size: 12px;
            line-height: 1.45;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .7px;
            word-break: break-word;
        }

        #uiexInstructorVerify .iv-profile-actions {
            padding: 0 22px 22px;
        }

        #uiexInstructorVerify .iv-profile-btn {
            width: 100%;
            height: 48px;
            border: 2px solid var(--iv-primary);
            border-radius: 999px;
            background: #ffffff;
            color: var(--iv-primary);
            text-decoration: none;
            font-size: 13px;
            line-height: 1;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: .22s ease;
        }

        #uiexInstructorVerify .iv-profile-btn:hover {
            background: var(--iv-primary);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(37, 99, 235, 0.18);
        }

        #uiexInstructorVerify .iv-info {
            min-width: 0;
            padding-top: 24px;
        }

        #uiexInstructorVerify .iv-info-block {
            padding: 0 0 24px;
            margin: 0 0 24px;
            border-bottom: 1px solid #e8e9ee;
        }

        #uiexInstructorVerify .iv-info-block:last-child {
            margin-bottom: 0;
        }

        #uiexInstructorVerify .iv-info-title {
            margin: 0 0 7px;
            color: var(--iv-text);
            font-size: 16px;
            line-height: 1.25;
            letter-spacing: -0.35px;
            font-weight: 850;
        }

        #uiexInstructorVerify .iv-info-text {
            margin: 0;
            color: var(--iv-muted);
            font-size: 13px;
            line-height: 1.55;
            font-weight: 600;
        }

        #uiexInstructorVerify .iv-info-link {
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

        #uiexInstructorVerify .iv-mini-card {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            padding: 20px;
        }

        #uiexInstructorVerify .iv-mini-card-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            background: #ffffff;
            border: 2px solid var(--iv-primary);
            color: var(--iv-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }

        #uiexInstructorVerify .iv-mini-card-title {
            margin: 0 0 7px;
            color: var(--iv-text);
            font-size: 15px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexInstructorVerify .iv-mini-card-text {
            margin: 0;
            color: var(--iv-muted);
            font-size: 13px;
            line-height: 1.6;
            font-weight: 600;
        }

        #uiexInstructorVerify .iv-stats-section {
            padding: 0 0 96px;
            position: relative;
            z-index: 2;
        }

        #uiexInstructorVerify .iv-stats-card {
            width: 100%;
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.045);
            border-radius: 24px;
            padding: 18px;
            overflow: hidden;
        }

        #uiexInstructorVerify .iv-stats-top {
            padding: 8px 6px 18px;
        }

        #uiexInstructorVerify .iv-stats-title {
            margin: 0;
            color: var(--iv-text);
            font-size: 18px;
            line-height: 1.25;
            letter-spacing: -0.4px;
            font-weight: 850;
        }

        #uiexInstructorVerify .iv-stats-text {
            margin: 5px 0 0;
            color: var(--iv-muted);
            font-size: 13px;
            line-height: 1.55;
            font-weight: 600;
            max-width: 620px;
        }

        #uiexInstructorVerify .iv-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        #uiexInstructorVerify .iv-stat-item {
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            padding: 22px;
        }

        #uiexInstructorVerify .iv-stat-value {
            display: block;
            color: var(--iv-primary);
            font-size: 28px;
            line-height: 1.1;
            font-weight: 950;
            letter-spacing: -1px;
            margin-bottom: 7px;
        }

        #uiexInstructorVerify .iv-stat-label {
            margin: 0;
            color: var(--iv-muted);
            font-size: 12px;
            line-height: 1.55;
            font-weight: 650;
        }

        @media (max-width: 1100px) {
            #uiexInstructorVerify .iv-layout {
                grid-template-columns: 450px 1fr;
                gap: 52px;
            }
        }

        @media (max-width: 1024px) {
            #uiexInstructorVerify .iv-layout {
                grid-template-columns: 1fr;
                gap: 42px;
                max-width: 680px;
                margin: 0 auto;
            }

            #uiexInstructorVerify .iv-info {
                padding-top: 0;
            }

            #uiexInstructorVerify .iv-main-section {
                padding-bottom: 82px;
            }

            #uiexInstructorVerify .iv-stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            #uiexInstructorVerify {
                overflow-x: hidden;
            }

            #uiexInstructorVerify .iv-container {
                max-width: 100%;
                padding: 0 18px;
            }

            #uiexInstructorVerify .iv-hero {
                padding: 66px 0 34px;
            }

            #uiexInstructorVerify .iv-title {
                font-size: 42px;
                line-height: 1.04;
                letter-spacing: -2.2px;
            }

            #uiexInstructorVerify .iv-subtitle {
                max-width: 96%;
                font-size: 14px;
                line-height: 1.65;
            }

            #uiexInstructorVerify .iv-main-section {
                padding: 18px 0 72px;
            }

            #uiexInstructorVerify .iv-layout {
                width: 100%;
                max-width: 100%;
                gap: 34px;
            }

            #uiexInstructorVerify .iv-card {
                padding: 22px;
                border-radius: 18px;
            }

            #uiexInstructorVerify .iv-control {
                height: 46px;
                font-size: 13px;
            }

            #uiexInstructorVerify .iv-submit {
                font-size: 16px;
            }

            #uiexInstructorVerify .iv-result-top {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px;
            }

            #uiexInstructorVerify .iv-profile {
                grid-template-columns: 70px 1fr;
                gap: 14px;
                padding: 18px;
            }

            #uiexInstructorVerify .iv-profile-img {
                width: 70px;
                height: 70px;
                border-radius: 16px;
            }

            #uiexInstructorVerify .iv-profile-name {
                font-size: 16px;
            }

            #uiexInstructorVerify .iv-profile-actions {
                padding: 0 18px 18px;
            }

            #uiexInstructorVerify .iv-info-block {
                padding-bottom: 22px;
                margin-bottom: 22px;
            }

            #uiexInstructorVerify .iv-mini-card {
                padding: 18px;
            }

            #uiexInstructorVerify .iv-stats-section {
                padding-bottom: 72px;
            }

            #uiexInstructorVerify .iv-stats-card {
                padding: 14px;
                border-radius: 20px;
            }

            #uiexInstructorVerify .iv-stat-item {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            #uiexInstructorVerify .iv-container {
                padding: 0 14px;
            }

            #uiexInstructorVerify .iv-hero {
                padding: 52px 0 26px;
            }

            #uiexInstructorVerify .iv-title {
                font-size: 34px;
                line-height: 1.06;
                letter-spacing: -1.7px;
            }

            #uiexInstructorVerify .iv-title span {
                letter-spacing: -1px;
            }

            #uiexInstructorVerify .iv-subtitle {
                font-size: 13px;
                line-height: 1.6;
                margin-top: 12px;
            }

            #uiexInstructorVerify .iv-main-section {
                padding: 12px 0 58px;
            }

            #uiexInstructorVerify .iv-card {
                padding: 18px;
                border-radius: 18px;
            }

            #uiexInstructorVerify .iv-card-heading {
                font-size: 16px;
            }

            #uiexInstructorVerify .iv-card-text {
                font-size: 12.5px;
                margin-bottom: 18px;
            }

            #uiexInstructorVerify .iv-label {
                font-size: 11.5px;
            }

            #uiexInstructorVerify .iv-control {
                height: 45px;
                padding: 0 12px;
                font-size: 12.5px;
            }

            #uiexInstructorVerify .iv-submit {
                font-size: 15px;
                gap: 8px;
            }

            #uiexInstructorVerify .iv-alert {
                padding: 13px 14px;
                font-size: 12.5px;
                border-radius: 12px;
            }

            #uiexInstructorVerify .iv-result {
                border-radius: 16px;
            }

            #uiexInstructorVerify .iv-result-top {
                padding: 16px;
            }

            #uiexInstructorVerify .iv-result-title {
                font-size: 14px;
            }

            #uiexInstructorVerify .iv-result-subtitle {
                font-size: 11.5px;
            }

            #uiexInstructorVerify .iv-profile {
                grid-template-columns: 1fr;
                text-align: center;
                justify-items: center;
                padding: 18px 16px;
            }

            #uiexInstructorVerify .iv-profile-img {
                width: 82px;
                height: 82px;
                border-radius: 18px;
            }

            #uiexInstructorVerify .iv-profile-spec {
                font-size: 11px;
            }

            #uiexInstructorVerify .iv-profile-actions {
                padding: 0 16px 16px;
            }

            #uiexInstructorVerify .iv-profile-btn {
                height: 46px;
                font-size: 12.5px;
            }

            #uiexInstructorVerify .iv-info-title {
                font-size: 15px;
            }

            #uiexInstructorVerify .iv-info-text,
            #uiexInstructorVerify .iv-info-link,
            #uiexInstructorVerify .iv-mini-card-text {
                font-size: 12.5px;
            }

            #uiexInstructorVerify .iv-mini-card {
                padding: 16px;
                border-radius: 16px;
            }

            #uiexInstructorVerify .iv-mini-card-icon {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                font-size: 16px;
            }

            #uiexInstructorVerify .iv-stats-section {
                padding-bottom: 58px;
            }

            #uiexInstructorVerify .iv-stats-title {
                font-size: 16px;
            }

            #uiexInstructorVerify .iv-stats-text {
                font-size: 12.5px;
            }

            #uiexInstructorVerify .iv-stat-item {
                padding: 18px;
                border-radius: 16px;
            }

            #uiexInstructorVerify .iv-stat-value {
                font-size: 25px;
            }

            #uiexInstructorVerify .iv-stat-label {
                font-size: 12px;
            }
        }

        @media (max-width: 360px) {
            #uiexInstructorVerify .iv-container {
                padding: 0 12px;
            }

            #uiexInstructorVerify .iv-title {
                font-size: 31px;
                letter-spacing: -1.4px;
            }

            #uiexInstructorVerify .iv-card {
                padding: 16px;
            }

            #uiexInstructorVerify .iv-control {
                font-size: 12px;
            }

            #uiexInstructorVerify .iv-submit {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main id="uiexInstructorVerify">
    <div class="iv-page-bg">
        <div class="iv-shape iv-shape-left"></div>
        <div class="iv-shape iv-shape-right"></div>
    </div>

    <section class="iv-hero">
        <div class="iv-container">
            <h1 class="iv-title">Instructor <span>&amp;</span> verification</h1>
            <p class="iv-subtitle">
                Enter the unique instructor identification code to verify official academic standing and professional trainer records.
            </p>
        </div>
    </section>

    <section class="iv-main-section">
        <div class="iv-container">
            <div class="iv-layout">

                <section class="iv-card">
                    <h2 class="iv-card-heading">Verify instructor records</h2>
                    <p class="iv-card-text">
                        Type the instructor ID exactly as it appears in the official registry.
                    </p>

                    <form id="instructorForm" autocomplete="off">
                        <div class="iv-field">
                            <label class="iv-label" for="instructor_code">Instructor ID *</label>
                            <input
                                type="text"
                                id="instructor_code"
                                name="instructor_code"
                                class="iv-control"
                                placeholder="e.g. US-EX-2026-XXXX"
                                required
                            >
                        </div>

                        <button type="submit" class="iv-submit" id="submitBtn">
                            Verify credential
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>

                    <div id="errorNotice" class="iv-alert iv-alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Error: No trainer was found matching the entered ID.</span>
                    </div>

                    <div id="resultArea" class="iv-result">
                        <div class="iv-result-top">
                            <div>
                                <h3 class="iv-result-title">Instructor record found</h3>
                                <p class="iv-result-subtitle">This trainer was found in the official registry.</p>
                            </div>
                        </div>

                        <div class="iv-profile">
                            <img id="res_img" class="iv-profile-img" src="" alt="Instructor">

                            <div>
                                <h3 id="res_name" class="iv-profile-name"></h3>
                                <p id="res_spec" class="iv-profile-spec"></p>
                            </div>
                        </div>

                        <div class="iv-profile-actions">
                            <a href="#" id="res_link" class="iv-profile-btn">
                                View full profile
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </section>

                <aside class="iv-info">
                    <div class="iv-info-block">
                        <h3 class="iv-info-title">Instant instructor check</h3>
                        <p class="iv-info-text">
                            The instructor information is checked directly from the official trainer registry database.
                        </p>
                    </div>

                    <div class="iv-info-block">
                        <h3 class="iv-info-title">Official profile records</h3>
                        <p class="iv-info-text">
                            Verification details include instructor name, specialty, profile image and official profile page.
                        </p>
                    </div>

                    <div class="iv-info-block">
                        <h3 class="iv-info-title">Need support?</h3>
                        <p class="iv-info-text">
                            If the instructor ID is not found, please contact our support team.
                        </p>
                        <a class="iv-info-link" href="mailto:info@usainternationalexperts.com">
                            info@usainternationalexperts.com
                        </a>
                    </div>

                    <div class="iv-mini-card">
                        <div class="iv-mini-card-icon">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>

                        <h3 class="iv-mini-card-title">Secure trainer verification</h3>
                        <p class="iv-mini-card-text">
                            This page helps verify instructor authenticity through the official instructor ID.
                        </p>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <section class="iv-stats-section">
        <div class="iv-container">
            <div class="iv-stats-card">
                <div class="iv-stats-top">
                    <h3 class="iv-stats-title">Trusted verification data</h3>
                    <p class="iv-stats-text">
                        Consolidated verification records for academic trainers, professional educators and certified experts.
                    </p>
                </div>

                <div class="iv-stats-grid">
                    <div class="iv-stat-item">
                        <span class="iv-stat-value">1.2k+</span>
                        <p class="iv-stat-label">Certified professionals globally registered in our database.</p>
                    </div>

                    <div class="iv-stat-item">
                        <span class="iv-stat-value">25+</span>
                        <p class="iv-stat-label">Participating nations maintaining high professional standards.</p>
                    </div>

                    <div class="iv-stat-item">
                        <span class="iv-stat-value">100%</span>
                        <p class="iv-stat-label">All credentials undergo multi-stage auditing for authenticity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function escapeHtml(value) {
        return String(value ?? "")
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    $("#instructorForm").on("submit", function(e) {
        e.preventDefault();

        const code = $("#instructor_code").val().trim();
        const btn = $("#submitBtn");
        const errorBox = $("#errorNotice");
        const resultBox = $("#resultArea");

        if (!code) {
            errorBox.css("display", "flex").hide().fadeIn();
            return;
        }

        errorBox.hide();
        resultBox.hide();

        btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Checking...').prop("disabled", true);

        $.ajax({
            url: window.location.href,
            type: "POST",
            dataType: "json",
            data: {
                get_instructor: true,
                instructor_code: code
            },
            success: function(res) {
                if (res && res.success && res.data) {
                    const d = res.data;

                    $("#res_name").text(d.full_name || "-");
                    $("#res_spec").text(d.specialty || "-");

                    const img = d.profile_image && String(d.profile_image).trim() !== ""
                        ? d.profile_image
                        : "/images/default-profile.png";

                    $("#res_img").attr("src", img);

                    const slug = d.profile_slug ? String(d.profile_slug).replace(/^\/+/, "") : "#";
                    $("#res_link").attr("href", slug !== "#" ? "instructor/" + slug : "#");

                    resultBox.fadeIn();
                } else {
                    errorBox.find("span").text("Error: No trainer was found matching the entered ID.");
                    errorBox.css("display", "flex").hide().fadeIn();

                    setTimeout(function() {
                        errorBox.fadeOut();
                    }, 4500);
                }
            },
            error: function() {
                errorBox.find("span").text("Connection error. Please try again.");
                errorBox.css("display", "flex").hide().fadeIn();

                setTimeout(function() {
                    errorBox.fadeOut();
                }, 4500);
            },
            complete: function() {
                btn.html('Verify credential <i class="fa-solid fa-arrow-right"></i>').prop("disabled", false);
            }
        });
    });
</script>

</body>
</html>