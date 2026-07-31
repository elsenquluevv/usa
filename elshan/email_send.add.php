<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/*
|--------------------------------------------------------------------------
| Form və Modal dəyişənləri
|--------------------------------------------------------------------------
*/
$fullName = '';
$email = '';

$modalShow = false;
$modalType = '';
$modalTitle = '';
$modalMessage = '';

/*
|--------------------------------------------------------------------------
| Database bağlantısı
|--------------------------------------------------------------------------
*/
$pdo = null;
$dbFile = __DIR__ . '/config/db.php';

if (file_exists($dbFile)) {
    require_once $dbFile;
}

/*
|--------------------------------------------------------------------------
| Tokenli email qeydini əvvəlcədən bazaya yazırıq
|--------------------------------------------------------------------------
| Email göndərilməzdən əvvəl qeyd yaradılır.
| Beləliklə emaildəki feedback linkinin tokeni əvvəlcədən bazada mövcud olur.
|--------------------------------------------------------------------------
*/
function createEmailSendRecord($pdo, $fullName, $email, $feedbackToken) {
    if (!($pdo instanceof PDO)) {
        return false;
    }

    $insert = $pdo->prepare("
        INSERT INTO email_send (
            full_name,
            email,
            detail,
            feedback_token,
            feedback_status,
            feedback_submitted_at
        ) VALUES (
            :full_name,
            :email,
            'Failed',
            :feedback_token,
            'Pending',
            NULL
        )
    ");

    $insert->execute([
        ':full_name'      => $fullName,
        ':email'          => $email,
        ':feedback_token' => $feedbackToken
    ]);

    return (int)$pdo->lastInsertId();
}

/*
|--------------------------------------------------------------------------
| Email nəticəsini yeniləyirik
|--------------------------------------------------------------------------
*/
function updateEmailSendResult($pdo, $recordId, $detail) {
    if (!($pdo instanceof PDO) || !$recordId) {
        return false;
    }

    $update = $pdo->prepare("
        UPDATE email_send
        SET detail = :detail
        WHERE id = :id
    ");

    return $update->execute([
        ':detail' => $detail,
        ':id'     => $recordId
    ]);
}

/*
|--------------------------------------------------------------------------
| Form göndərildikdə bütün proses bu səhifənin içində işləyir
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_email'])) {

    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    /*
    |--------------------------------------------------------------------------
    | Forma nəzarət
    |--------------------------------------------------------------------------
    */
    if ($fullName === '') {

        $modalShow = true;
        $modalType = 'danger';
        $modalTitle = 'Mesaj göndərilmədi';
        $modalMessage = 'Zəhmət olmasa iştirakçının ad və soyadını daxil edin.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $modalShow = true;
        $modalType = 'danger';
        $modalTitle = 'Mesaj göndərilmədi';
        $modalMessage = 'Zəhmət olmasa düzgün email ünvanı daxil edin.';

    } elseif (!($pdo instanceof PDO)) {

        $modalShow = true;
        $modalType = 'danger';
        $modalTitle = 'Mesaj göndərilmədi';
        $modalMessage = 'Database bağlantısı düzgün qurulmayıb.';

    } else {

        /*
        |--------------------------------------------------------------------------
        | Ayrı saxlanılan email_message.php faylı yüklənir
        |--------------------------------------------------------------------------
        */
        $emailMessageFile = __DIR__ . '/email_message.php';

        if (!file_exists($emailMessageFile)) {

            $modalShow = true;
            $modalType = 'danger';
            $modalTitle = 'Mesaj göndərilmədi';
            $modalMessage = 'email_message.php faylı tapılmadı.';

        } else {

            require_once $emailMessageFile;

            if (
                !function_exists('getFeedbackEmailSubject') ||
                !function_exists('getFeedbackEmailHtml') ||
                !function_exists('getFeedbackEmailText')
            ) {

                $modalShow = true;
                $modalType = 'danger';
                $modalTitle = 'Mesaj göndərilmədi';
                $modalMessage = 'Email mesaj funksiyaları düzgün qurulmayıb.';

            } else {

                /*
                |--------------------------------------------------------------------------
                | PHPMailer qovluğunun avtomatik tapılması
                |--------------------------------------------------------------------------
                | Bu iki variantdan birini avtomatik tapacaq:
                | /elshan/PHPMailer/src/
                | /PHPMailer/src/
                |--------------------------------------------------------------------------
                */
                $phpMailerPaths = [
                    __DIR__ . '/PHPMailer/src/',
                    __DIR__ . '/../PHPMailer/src/'
                ];

                $phpMailerPath = null;

                foreach ($phpMailerPaths as $path) {
                    if (
                        file_exists($path . 'Exception.php') &&
                        file_exists($path . 'PHPMailer.php') &&
                        file_exists($path . 'SMTP.php')
                    ) {
                        $phpMailerPath = $path;
                        break;
                    }
                }

                if ($phpMailerPath === null) {

                    $modalShow = true;
                    $modalType = 'danger';
                    $modalTitle = 'Mesaj göndərilmədi';
                    $modalMessage = 'PHPMailer faylları serverdə tapılmadı.';

                } else {

                    require_once $phpMailerPath . 'Exception.php';
                    require_once $phpMailerPath . 'PHPMailer.php';
                    require_once $phpMailerPath . 'SMTP.php';

                    /*
                    |--------------------------------------------------------------------------
                    | Unikal Feedback Token yaradılır
                    |--------------------------------------------------------------------------
                    | 64 simvolluq təhlükəsiz token:
                    | feedback.php?token=TOKEN
                    |--------------------------------------------------------------------------
                    */
                    try {
                        $feedbackToken = bin2hex(random_bytes(32));
                    } catch (Throwable $exception) {
                        $feedbackToken = '';
                    }

                    if ($feedbackToken === '') {

                        $modalShow = true;
                        $modalType = 'danger';
                        $modalTitle = 'Mesaj göndərilmədi';
                        $modalMessage = 'Feedback linki yaradıla bilmədi.';

                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | Email göndərilməmişdən əvvəl token bazaya yazılır
                        |--------------------------------------------------------------------------
                        */
                        $emailSendId = false;

                        try {
                            $emailSendId = createEmailSendRecord(
                                $pdo,
                                $fullName,
                                $email,
                                $feedbackToken
                            );
                        } catch (Throwable $exception) {
                            $emailSendId = false;
                        }

                        if (!$emailSendId) {

                            $modalShow = true;
                            $modalType = 'danger';
                            $modalTitle = 'Mesaj göndərilmədi';
                            $modalMessage = 'Feedback linki bazada yaradıla bilmədi.';

                        } else {

                            $detail = 'Failed';

                            /*
                            |--------------------------------------------------------------------------
                            | Email göndərmə prosesi
                            |--------------------------------------------------------------------------
                            */
                            try {
                                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

                                $mail->SMTPDebug = 0;
                                $mail->isSMTP();
                                $mail->Host       = 'smtp.dreamhost.com';
                                $mail->SMTPAuth   = true;
                                $mail->Username   = 'info@usainternationalexperts.com';

                                /*
                                 * Buraya işləyən SMTP şifrənizi yazın.
                                 * Təhlükəsizlik üçün şifrəni server environment daxilində
                                 * saxlamağınız daha məqsədəuyğundur.
                                 */
                                $mail->Password   = getenv('SMTP_PASSWORD') ?: 'Elsen2006elik';

                                $mail->SMTPSecure = 'tls';
                                $mail->Port       = 587;
                                $mail->CharSet    = 'UTF-8';
                                $mail->Encoding   = 'base64';

                                $mail->setFrom(
                                    'info@usainternationalexperts.com',
                                    'USA International Experts Advancement'
                                );

                                $mail->addAddress($email, $fullName);

                                $mail->addReplyTo(
                                    'info@usainternationalexperts.com',
                                    'USA International Experts Advancement'
                                );

                                $mail->isHTML(true);

                                /*
                                |--------------------------------------------------------------------------
                                | Full Name və Token email_message.php faylına göndərilir
                                |--------------------------------------------------------------------------
                                | Full Name: Dear Ad Soyad,
                                | Token: Share Your Feedback düyməsinin linkinə yazılır.
                                |--------------------------------------------------------------------------
                                */
                                $mail->Subject = getFeedbackEmailSubject();
                                $mail->Body    = getFeedbackEmailHtml($fullName, $feedbackToken);
                                $mail->AltBody = getFeedbackEmailText($fullName, $feedbackToken);

                                $mail->send();

                                $detail = 'Successful';

                                try {
                                    updateEmailSendResult($pdo, $emailSendId, 'Successful');

                                    $modalShow = true;
                                    $modalType = 'success';
                                    $modalTitle = 'Mesaj göndərildi';
                                    $modalMessage = 'Feedback sorğusu iştirakçının email ünvanına uğurla göndərildi.';

                                } catch (Throwable $exception) {

                                    $modalShow = true;
                                    $modalType = 'danger';
                                    $modalTitle = 'Status yenilənmədi';
                                    $modalMessage = 'Email göndərildi, lakin feedback linkinin statusu bazada yenilənə bilmədi.';
                                }

                            } catch (Throwable $exception) {

                                $detail = 'Failed';

                                try {
                                    updateEmailSendResult($pdo, $emailSendId, 'Failed');
                                } catch (Throwable $dbException) {
                                    // Qeyd əvvəlcədən Failed olaraq yaradılıb.
                                }

                                $modalShow = true;
                                $modalType = 'danger';
                                $modalTitle = 'Mesaj göndərilmədi';
                                $modalMessage = 'Email göndərilə bilmədi. SMTP məlumatlarını yoxlayın.';
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | Uğurlu göndərildikdə form sahələri təmizlənir
                            |--------------------------------------------------------------------------
                            */
                            if ($detail === 'Successful') {
                                $fullName = '';
                                $email = '';
                            }
                        }
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Email Göndər | Premium Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --border: #e5e7eb;
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --green: #16a34a;
            --green-soft: #ecfdf3;
            --red: #ef4444;
            --red-soft: #fef2f2;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg) !important;
            color: var(--text);
        }

        body.modal-open-custom {
            overflow: hidden;
        }

        .content-wrapper {
            background: var(--bg) !important;
            padding-top: 10px;
        }

        .page-wrap {
            padding-bottom: 34px;
        }

        .page-header-custom {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px 22px;
            margin: 18px 0;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .page-title-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .page-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: rgba(37, 99, 235, 0.10);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .page-header-custom h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--text);
        }

        .page-header-custom p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .btn-back {
            height: 42px;
            padding: 0 17px;
            border-radius: 12px;
            background: #ffffff;
            color: var(--primary) !important;
            border: 1px solid rgba(37, 99, 235, 0.17);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-back:hover {
            background: rgba(37, 99, 235, 0.07);
            color: var(--primary-dark) !important;
            transform: translateY(-1px);
        }

        .form-wrapper {
            max-width: 680px;
            margin: 0 auto;
        }

        .clean-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .form-hero {
            position: relative;
            padding: 30px;
            background:
                radial-gradient(circle at 92% 15%, rgba(255, 255, 255, 0.19), transparent 22%),
                linear-gradient(135deg, #2563eb 0%, #3246d3 100%);
            color: #ffffff;
        }

        .form-hero-icon {
            width: 52px;
            height: 52px;
            margin-bottom: 19px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.17);
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
        }

        .form-hero h2 {
            margin: 0 0 8px;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .form-hero p {
            margin: 0;
            max-width: 510px;
            color: rgba(255, 255, 255, 0.83);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.7;
        }

        .form-body {
            padding: 30px;
        }

        .form-group-custom {
            margin-bottom: 21px;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .required {
            color: var(--red);
        }

        .input-box {
            position: relative;
        }

        .input-box i {
            position: absolute;
            left: 17px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 15px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            height: 55px;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: #f8fafc;
            padding: 0 16px 0 47px;
            font-family: inherit;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            outline: none;
            transition: 0.2s ease;
        }

        .form-input::placeholder {
            color: #9ca3af;
            font-weight: 500;
        }

        .form-input:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        .btn-send {
            width: 100%;
            height: 55px;
            margin-top: 8px;
            border: none;
            border-radius: 14px;
            background: var(--primary);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 21px rgba(37, 99, 235, 0.24);
            transition: 0.2s ease;
        }

        .btn-send:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-send:disabled {
            opacity: 0.75;
            cursor: not-allowed;
            transform: none;
        }

        .btn-send .send-loading {
            display: none;
        }

        .btn-send.loading .send-normal {
            display: none;
        }

        .btn-send.loading .send-loading {
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }

        .result-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(15, 23, 42, 0.28);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            animation: overlayFade 0.22s ease;
        }

        .result-modal {
            width: 100%;
            max-width: 370px;
            background: #ffffff;
            border-radius: 20px;
            padding: 30px 25px 22px;
            text-align: center;
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.18);
            animation: modalShow 0.23s ease;
        }

        .result-icon {
            width: 61px;
            height: 61px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .result-icon.success {
            background: var(--green-soft);
            color: var(--green);
        }

        .result-icon.danger {
            background: var(--red-soft);
            color: var(--red);
        }

        .result-modal h3 {
            margin: 0 0 9px;
            color: var(--text);
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.35px;
        }

        .result-modal p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.65;
        }

        .countdown-box {
            margin-top: 21px;
            padding: 12px 13px;
            border-radius: 12px;
            background: #f8fafc;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .countdown-number {
            color: var(--primary);
            font-size: 16px;
            font-weight: 800;
            margin-right: 3px;
        }

        .progress-track {
            height: 4px;
            margin-top: 17px;
            border-radius: 99px;
            overflow: hidden;
            background: #e9eef6;
        }

        .progress-inner {
            width: 100%;
            height: 100%;
            border-radius: 99px;
            background: var(--primary);
            transform-origin: left center;
            animation: progressDown 3s linear forwards;
        }

        @keyframes overlayFade {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes progressDown {
            from {
                transform: scaleX(1);
            }

            to {
                transform: scaleX(0);
            }
        }

        @media (max-width: 991.98px) {
            .content-wrapper {
                padding-bottom: 25px !important;
            }

            .container-fluid.page-wrap {
                padding-left: 14px;
                padding-right: 14px;
            }

            .page-header-custom {
                margin-top: 14px;
                padding: 17px;
                border-radius: 17px;
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title-box {
                width: 100%;
            }

            .page-icon {
                width: 44px;
                height: 44px;
                border-radius: 14px;
                font-size: 19px;
            }

            .page-header-custom h1 {
                font-size: 21px;
            }

            .btn-back {
                width: 100%;
            }

            .form-wrapper {
                max-width: none;
            }

            .clean-card {
                border-radius: 17px;
            }

            .form-hero,
            .form-body {
                padding: 23px 19px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed <?= $modalShow ? 'modal-open-custom' : '' ?>">
<div class="wrapper">

<?php include "dashboard.php"; ?>

<div class="content-wrapper">
    <div class="container-fluid px-md-5 page-wrap">

        <div class="page-header-custom">
            <div class="page-title-box">
                <div class="page-icon">
                    <i class="fa-regular fa-paper-plane"></i>
                </div>

                <div>
                    <h1>Yeni Email Göndər</h1>
                    <p>İştirakçıya feedback sorğusu göndərin.</p>
                </div>
            </div>

            <a href="email-send.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i>
                Email Siyahısına Qayıt
            </a>
        </div>

        <div class="form-wrapper">
            <div class="clean-card">

                <div class="form-hero">
                    <div class="form-hero-icon">
                        <i class="fa-regular fa-envelope"></i>
                    </div>

                    <h2>Feedback Email Göndər</h2>
                    <p>İştirakçının adını və email ünvanını daxil edərək rəsmi feedback sorğusunu göndərin.</p>
                </div>

                <div class="form-body">

                    <form method="POST" action="" id="emailSendForm">

                        <input type="hidden" name="send_email" value="1">

                        <div class="form-group-custom">
                            <label class="form-label" for="full_name">
                                Full Name <span class="required">*</span>
                            </label>

                            <div class="input-box">
                                <i class="fa-regular fa-user"></i>

                                <input type="text"
                                       id="full_name"
                                       name="full_name"
                                       class="form-input"
                                       placeholder="Enter participant full name"
                                       value="<?= e($fullName) ?>"
                                       autocomplete="name"
                                       maxlength="255"
                                       required>
                            </div>
                        </div>

                        <div class="form-group-custom">
                            <label class="form-label" for="email">
                                Email Address <span class="required">*</span>
                            </label>

                            <div class="input-box">
                                <i class="fa-regular fa-envelope"></i>

                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-input"
                                       placeholder="participant@gmail.com"
                                       value="<?= e($email) ?>"
                                       autocomplete="email"
                                       maxlength="255"
                                       required>
                            </div>
                        </div>

                        <button type="submit" class="btn-send" id="sendButton">
                            <span class="send-normal">
                                <i class="fa-regular fa-paper-plane"></i>
                                Email Göndər
                            </span>

                            <span class="send-loading">
                                <i class="fa-solid fa-spinner fa-spin"></i>
                                Göndərilir...
                            </span>
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>

</div>

<?php if ($modalShow): ?>
    <div class="result-overlay">
        <div class="result-modal">

            <?php if ($modalType === 'success'): ?>
                <div class="result-icon success">
                    <i class="fa-solid fa-check"></i>
                </div>
            <?php else: ?>
                <div class="result-icon danger">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            <?php endif; ?>

            <h3><?= e($modalTitle) ?></h3>

            <p><?= e($modalMessage) ?></p>

            <div class="countdown-box">
                <span class="countdown-number" id="countdownNumber">3</span>
                saniyə sonra email siyahısına yönləndirilirsiniz.
            </div>

            <div class="progress-track">
                <div class="progress-inner"></div>
            </div>

        </div>
    </div>
<?php endif; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('emailSendForm');
    const sendButton = document.getElementById('sendButton');

    if (form && sendButton) {
        form.addEventListener('submit', function () {
            sendButton.disabled = true;
            sendButton.classList.add('loading');
        });
    }

    <?php if ($modalShow): ?>
        let seconds = 3;
        const countdownNumber = document.getElementById('countdownNumber');

        const countdownTimer = setInterval(function () {
            seconds--;

            if (seconds <= 0) {
                clearInterval(countdownTimer);
                countdownNumber.textContent = '0';
                window.location.href = 'email-send.php';
                return;
            }

            countdownNumber.textContent = seconds;
        }, 1000);
    <?php endif; ?>
});
</script>

</body>
</html>