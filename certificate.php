<?php
declare(strict_types=1);

require_once 'config/db.php';

/*
|--------------------------------------------------------------------------
| PAGE URL HELPERS
|--------------------------------------------------------------------------
*/

function getPageUrl(): string
{
    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'usainternationalexperts.com';

    $path = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/certificate',
        PHP_URL_PATH
    );

    return $scheme . '://' . $host . ($path ?: '/certificate');
}

/*
|--------------------------------------------------------------------------
| CERTIFICATE DATABASE SEARCH
|--------------------------------------------------------------------------
*/

function findCertificate(PDO $pdo, string $certificateId): ?array
{
    $certificateId = trim($certificateId);

    if ($certificateId === '') {
        return null;
    }

    $query = "
        SELECT
            certificate_id,
            student_name,
            course_name,
            issue_date,
            status,
            country
        FROM certificates
        WHERE certificate_id = :cert_id
        LIMIT 1
    ";

    $stmt = $pdo->prepare($query);

    $stmt->execute([
        'cert_id' => $certificateId
    ]);

    $certificate = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$certificate) {
        return null;
    }

    return $certificate;
}

/*
|--------------------------------------------------------------------------
| AJAX certificate verification
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['verify_cert'])
) {
    try {
        $certificateId = trim(
            (string) ($_POST['cert_id'] ?? '')
        );

        $certificate = findCertificate(
            $pdo,
            $certificateId
        );

        if (!$certificate) {
            echo json_encode([
                'success' => false,
                'data' => null
            ]);
            exit;
        }

        echo json_encode([
            'success' => true,
            'data' => $certificate
        ]);
        exit;

    } catch (Throwable $exception) {
        echo json_encode([
            'success' => false,
            'message' => 'Database connection error.'
        ]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Verify certificates issued by USA International Experts Advancement.">
    <title>Certificate Verification | USA International Experts</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #uiexCertVerify,
        #uiexCertVerify * {
            box-sizing: border-box;
        }

        #uiexCertVerify {
            --cv-bg: #ffffff;
            --cv-soft: #f7f7f8;
            --cv-card: #f4f4f5;
            --cv-border: #e6e7eb;
            --cv-text: #111114;
            --cv-muted: #73737c;
            --cv-primary: #2563eb;
            --cv-primary-2: #1d4ed8;
            width: 100%;
            max-width: 100%;
            background: #ffffff;
            color: var(--cv-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexCertVerify a {
            color: inherit;
        }

        #uiexCertVerify .cv-page-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexCertVerify .cv-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexCertVerify .cv-shape-left {
            top: 30px;
            left: -145px;
        }

        #uiexCertVerify .cv-shape-right {
            top: 28px;
            right: -120px;
        }

        #uiexCertVerify .cv-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexCertVerify .cv-hero {
            padding: 88px 0 48px;
            text-align: center;
        }

        #uiexCertVerify .cv-title {
            margin: 0;
            color: var(--cv-text);
            font-size: clamp(36px, 5vw, 54px);
            line-height: 1.02;
            letter-spacing: -2.8px;
            font-weight: 850;
        }

        #uiexCertVerify .cv-title span {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
        }

        #uiexCertVerify .cv-subtitle {
            max-width: 620px;
            margin: 14px auto 0;
            color: var(--cv-muted);
            font-size: 15px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexCertVerify .cv-main-section {
            padding: 26px 0 96px;
            position: relative;
            z-index: 2;
        }

        #uiexCertVerify .cv-layout {
            display: flex;
            justify-content: center;
            align-items: start;
        }

        #uiexCertVerify .cv-left-column {
            width: 100%;
            max-width: 620px;
            min-width: 0;
            margin: 0 auto;
        }

        #uiexCertVerify aside.cv-info {
            display: none;
        }

        #uiexCertVerify .cv-card {
            width: 100%;
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 20px;
            padding: 28px;
        }

        #uiexCertVerify .cv-card-heading {
            margin: 0 0 8px;
            color: var(--cv-text);
            font-size: 17px;
            font-weight: 800;
        }

        #uiexCertVerify .cv-card-text {
            margin: 0 0 22px;
            color: var(--cv-muted);
            font-size: 13px;
            font-weight: 600;
        }

        #uiexCertVerify .cv-field {
            margin-bottom: 17px;
        }

        #uiexCertVerify .cv-label {
            display: block;
            margin: 0 0 7px;
            color: #222226;
            font-size: 12px;
            font-weight: 750;
        }

        #uiexCertVerify .cv-control {
            width: 100%;
            height: 48px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 8px;
            outline: none;
            padding: 0 14px;
            color: var(--cv-text);
            font-size: 13px;
            font-weight: 700;
        }

        #uiexCertVerify .cv-submit {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            color: #090909;
            padding: 0.7em 1.7em;
            cursor: pointer;
            font-size: 18px;
            font-weight: 700;
            border-radius: 0.5em;
            background: #e8e8e8;
            border: 1px solid #e8e8e8;
            box-shadow: 6px 6px 12px #c5c5c5, -6px -6px 12px #ffffff;
        }

        #uiexCertVerify .cv-alert {
            display: none;
            align-items: flex-start;
            gap: 10px;
            margin-top: 18px;
            padding: 14px 15px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }

        #uiexCertVerify .cv-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        #uiexCertVerify .cv-status.active {
            background: #ecfdf3;
            color: #067647;
            border: 1px solid #abefc6;
        }

        #uiexCertVerify .cv-status.expired {
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }

        #uiexCertVerify .cv-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #2563eb;
            color: #ffffff;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 6px;
            text-decoration: none;
            white-space: nowrap;
        }

        #uiexCertVerify .cv-view-btn:hover {
            background-color: #1d4ed8;
        }

        #uiexCertVerify .cv-table-wrap {
            margin-top: 18px;
            display: none;
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            background: #ffffff;
        }

        #uiexCertVerify .cv-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }

        #uiexCertVerify .cv-table th {
            background: #f7f7f8;
            color: #73737c;
            text-align: left;
            padding: 16px 18px;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            border-bottom: 1px solid #e8e9ee;
        }

        #uiexCertVerify .cv-table td {
            padding: 18px;
            color: #111114;
            font-size: 13px;
            font-weight: 700;
            border-bottom: 1px solid #e8e9ee;
        }

        #uiexCertVerify .cv-image-card {
            position: relative;
            width: 100%;
            height: 250px;
            margin-top: 22px;
            border-radius: 20px;
            overflow: hidden;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 55%, #1239a6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #uiexCertVerify .cv-image-card img {
            height: 215px;
            object-fit: contain;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE — TABLET (≤ 1024px)
        |--------------------------------------------------------------------------
        */
        @media (max-width: 1024px) {
            #uiexCertVerify .cv-hero {
                padding: 64px 0 40px;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE — SMALL TABLET / LARGE MOBILE (≤ 768px)
        |--------------------------------------------------------------------------
        */
        @media (max-width: 768px) {
            #uiexCertVerify .cv-container {
                padding: 0 18px;
            }

            #uiexCertVerify .cv-hero {
                padding: 48px 0 32px;
            }

            #uiexCertVerify .cv-title {
                letter-spacing: -1.6px;
            }

            #uiexCertVerify .cv-subtitle {
                font-size: 14px;
                padding: 0 8px;
            }

            #uiexCertVerify .cv-main-section {
                padding: 16px 0 64px;
            }

            #uiexCertVerify .cv-card {
                padding: 22px 18px;
                border-radius: 16px;
            }

            #uiexCertVerify .cv-shape {
                width: 300px;
                height: 160px;
            }

            #uiexCertVerify .cv-shape-left {
                left: -170px;
            }

            #uiexCertVerify .cv-shape-right {
                right: -160px;
            }

            #uiexCertVerify .cv-image-card {
                height: 200px;
                margin-top: 18px;
                border-radius: 16px;
            }

            #uiexCertVerify .cv-image-card img {
                height: 170px;
            }

            #uiexCertVerify .cv-table th,
            #uiexCertVerify .cv-table td {
                padding: 13px 14px;
                font-size: 12px;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE — MOBILE (≤ 480px)
        |--------------------------------------------------------------------------
        */
        @media (max-width: 480px) {
            #uiexCertVerify .cv-container {
                padding: 0 14px;
            }

            #uiexCertVerify .cv-hero {
                padding: 40px 0 26px;
            }

            #uiexCertVerify .cv-title {
                font-size: 30px;
                letter-spacing: -1px;
            }

            #uiexCertVerify .cv-subtitle {
                font-size: 13px;
                line-height: 1.55;
                margin-top: 10px;
            }

            #uiexCertVerify .cv-main-section {
                padding: 10px 0 48px;
            }

            #uiexCertVerify .cv-card {
                padding: 18px 14px;
                border-radius: 14px;
            }

            #uiexCertVerify .cv-card-heading {
                font-size: 15px;
            }

            #uiexCertVerify .cv-card-text {
                font-size: 12.5px;
                margin-bottom: 18px;
            }

            #uiexCertVerify .cv-label {
                font-size: 11.5px;
            }

            #uiexCertVerify .cv-control {
                height: 46px;
                font-size: 13px;
            }

            #uiexCertVerify .cv-submit {
                font-size: 15px;
                padding: 0.75em 1.2em;
            }

            #uiexCertVerify .cv-alert {
                font-size: 12px;
                padding: 12px 13px;
            }

            #uiexCertVerify .cv-image-card {
                height: 160px;
                border-radius: 14px;
            }

            #uiexCertVerify .cv-image-card img {
                height: 130px;
            }

            #uiexCertVerify .cv-table-wrap {
                border-radius: 12px;
                margin-top: 14px;
            }

            #uiexCertVerify .cv-view-btn {
                padding: 6px 10px;
                font-size: 11px;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE — VERY SMALL MOBILE (≤ 360px)
        |--------------------------------------------------------------------------
        */
        @media (max-width: 360px) {
            #uiexCertVerify .cv-title {
                font-size: 26px;
            }

            #uiexCertVerify .cv-shape {
                display: none;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TOUCH DEVICE REFINEMENTS
        |--------------------------------------------------------------------------
        */
        @media (hover: none) and (pointer: coarse) {
            #uiexCertVerify .cv-submit:active {
                box-shadow: 2px 2px 6px #c5c5c5, -2px -2px 6px #ffffff;
                transform: translateY(1px);
            }

            #uiexCertVerify .cv-view-btn:active {
                background-color: #1d4ed8;
            }
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main id="uiexCertVerify">
    <div class="cv-page-bg">
        <div class="cv-shape cv-shape-left"></div>
        <div class="cv-shape cv-shape-right"></div>
    </div>

    <section class="cv-hero">
        <div class="cv-container">
            <h1 class="cv-title">Certificate <span>&amp;</span> verification</h1>
            <p class="cv-subtitle">
                Enter the unique certificate identification code to verify official academic records and student achievements instantly.
            </p>
        </div>
    </section>

    <section class="cv-main-section">
        <div class="cv-container">
            <div class="cv-layout">
                <div class="cv-left-column">
                    <section class="cv-card">
                        <h2 class="cv-card-heading">Official registry verification</h2>
                        <p class="cv-card-text">Type your certificate ID exactly as it appears on your certificate.</p>

                        <form id="certForm" autocomplete="off">
                            <div class="cv-field">
                                <label class="cv-label" for="cert_id">Certificate ID *</label>
                                <input type="text" id="cert_id" name="cert_id" class="cv-control" placeholder="e.g. USA-EX-2026-XXXX" required>
                            </div>

                            <button type="submit" class="cv-submit" id="submitBtn">
                                Verify record <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>

                        <div id="errorMsg" class="cv-alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Error: No valid records found for this identification code.</span>
                        </div>

                        <!-- Cədvət Bloku -->
                        <div class="cv-table-wrap" id="tableView">
                            <table class="cv-table">
                                <thead>
                                    <tr>
                                        <th>Credential ID</th>
                                        <th>Full Name</th>
                                        <th>Course / Program</th>
                                        <th>Valid Until</th>
                                        <th>Region</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="resultBody"></tbody>
                            </table>
                        </div>
                    </section>

                    <div class="cv-image-card">
                        <img src="/images/certificate-3d-icon-png-download-10887557.webp" alt="Certificate Verification">
                    </div>
                </div>

                <aside class="cv-info">
                    <!-- Yan panel məzmunu -->
                </aside>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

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

    function getValidUntil(issueDateStr) {
        if (!issueDateStr) {
            return "-";
        }

        const parsed = new Date(issueDateStr);

        if (isNaN(parsed.getTime())) {
            return "-";
        }

        parsed.setFullYear(parsed.getFullYear() + 3);

        const day = String(parsed.getDate()).padStart(2, "0");
        const month = String(parsed.getMonth() + 1).padStart(2, "0");
        const year = parsed.getFullYear();

        return `${year}-${month}-${day}`;
    }

    $("#certForm").on("submit", function(e) {
        e.preventDefault();

        const certId = $("#cert_id").val().trim();
        const btn = $("#submitBtn");
        const errorBox = $("#errorMsg");
        const tableView = $("#tableView");

        if (!certId) {
            errorBox.css("display", "flex").hide().fadeIn();
            return;
        }

        btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Verifying...').prop("disabled", true);
        errorBox.hide();
        tableView.hide();

        $.ajax({
            url: window.location.href,
            type: "POST",
            dataType: "json",
            data: {
                verify_cert: true,
                cert_id: certId
            },
            success: function(res) {
                if (res && res.success && res.data) {
                    const d = res.data;
                    const statusRaw = String(d.status || "");
                    const statusClass = statusRaw.toLowerCase() === "active" ? "active" : "expired";

                    // Burada View detail düyməsi ID-ni digər səhifəyə ötürür
                    const html = `
                        <tr>
                            <td style="color:var(--cv-primary); font-weight:900;">${escapeHtml(d.certificate_id || "-")}</td>
                            <td>${escapeHtml(d.student_name || "-")}</td>
                            <td>${escapeHtml(d.course_name || "-")}</td>
                            <td>${escapeHtml(getValidUntil(d.issue_date))}</td>
                            <td>${escapeHtml(d.country || "-")}</td>
                            <td>
                                <span class="cv-status ${statusClass}">
                                    ${escapeHtml(d.status || "-")}
                                </span>
                            </td>
                            <td>
                                <a href="certificate-detail.php?id=${encodeURIComponent(d.certificate_id)}" class="cv-view-btn">View detail</a>
                            </td>
                        </tr>
                    `;

                    $("#resultBody").html(html);
                    tableView.fadeIn();
                } else {
                    errorBox.css("display", "flex").hide().fadeIn();
                    setTimeout(() => errorBox.fadeOut(), 4500);
                }
            },
            error: function() {
                errorBox.find("span").text("Connection error. Please try again.");
                errorBox.css("display", "flex").hide().fadeIn();
                setTimeout(() => errorBox.fadeOut(), 4500);
            },
            complete: function() {
                btn.html('Verify record <i class="fa-solid fa-arrow-right"></i>').prop("disabled", false);
            }
        });
    });
</script>

</body>
</html>