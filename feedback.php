<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . '/config/db.php';

$thankYouEmailFile = __DIR__ . '/feedback_thank_you_email.php';

if (file_exists($thankYouEmailFile)) {
    require_once $thankYouEmailFile;
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function validFeedbackToken($token)
{
    return is_string($token)
        && strlen($token) === 64
        && ctype_xdigit($token);
}

function getExistingFeedback(PDO $pdo, int $emailSendId)
{
    $query = $pdo->prepare("
        SELECT id, email_send_id, detail, created_at
        FROM feedback_message
        WHERE email_send_id = :email_send_id
        LIMIT 1
    ");

    $query->execute([
        ':email_send_id' => $emailSendId
    ]);

    return $query->fetch(PDO::FETCH_ASSOC);
}

if (!isset($pdo) || !($pdo instanceof PDO)) {
    die('Database connection error.');
}

$success = '';
$error = '';
$linkClosed = false;

$feedbackRecord = null;
$existingFeedback = null;
$formAvailable = false;

$question1 = '';
$question2 = '';
$question3 = '';
$question4 = '';
$question5 = '';
$additionalSuggestion = '';

if (empty($_SESSION['feedback_form_csrf'])) {
    $_SESSION['feedback_form_csrf'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['feedback_form_csrf'];

$token = trim((string)($_GET['token'] ?? $_POST['feedback_token'] ?? ''));

/*
|--------------------------------------------------------------------------
| Token yoxlanışı
|--------------------------------------------------------------------------
*/

if ($token === '') {

    $linkClosed = true;
    $error = 'This link is closed. This feedback link is not assigned to you.';

} elseif (!validFeedbackToken($token)) {

    $linkClosed = true;
    $error = 'This link is closed. This feedback link is not assigned to you.';

} else {

    try {
        $recordQuery = $pdo->prepare("
            SELECT
                id,
                full_name,
                email,
                detail,
                feedback_token,
                feedback_status,
                feedback_submitted_at,
                created_at
            FROM email_send
            WHERE feedback_token = :feedback_token
              AND detail = 'Successful'
            LIMIT 1
        ");

        $recordQuery->execute([
            ':feedback_token' => $token
        ]);

        $feedbackRecord = $recordQuery->fetch(PDO::FETCH_ASSOC);

        if (!$feedbackRecord) {

            $linkClosed = true;
            $error = 'This link is closed. This feedback link is not assigned to you.';

        } else {

            $existingFeedback = getExistingFeedback($pdo, (int)$feedbackRecord['id']);

            if ($existingFeedback) {
                // Əgər feedback artıq göndərilibsə, birbaşa ana sayta yönləndiririk
                header('Location: https://www.usainternationalexperts.com/');
                exit;
            } else {

                if (($feedbackRecord['feedback_status'] ?? '') === 'Submitted') {
                    $repairStatus = $pdo->prepare("
                        UPDATE email_send
                        SET
                            feedback_status = 'Pending',
                            feedback_submitted_at = NULL
                        WHERE id = :id
                          AND feedback_token = :feedback_token
                    ");

                    $repairStatus->execute([
                        ':id' => (int)$feedbackRecord['id'],
                        ':feedback_token' => $token
                    ]);

                    $feedbackRecord['feedback_status'] = 'Pending';
                    $feedbackRecord['feedback_submitted_at'] = null;
                }

                $formAvailable = true;
            }
        }

    } catch (Throwable $exception) {

        error_log('Feedback token verification error: ' . $exception->getMessage());

        $linkClosed = true;
        $error = 'An error occurred while verifying your feedback link. Please try again later.';
    }
}

/*
|--------------------------------------------------------------------------
| Feedback form göndərilməsi (AJAX / JSON POST)
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['feedback_action'] ?? '') === 'submit_feedback' &&
    $feedbackRecord &&
    $formAvailable
) {
    header('Content-Type: application/json');
    
    $postedCsrf = (string)($_POST['csrf_token'] ?? '');

    $question1 = trim((string)($_POST['question_1'] ?? ''));
    $question2 = trim((string)($_POST['question_2'] ?? ''));
    $question3 = trim((string)($_POST['question_3'] ?? ''));
    $question4 = trim((string)($_POST['question_4'] ?? ''));
    $question5 = trim((string)($_POST['question_5'] ?? ''));
    $additionalSuggestion = trim((string)($_POST['additional_question_suggestion'] ?? ''));

    if (!hash_equals($csrfToken, $postedCsrf)) {
        echo json_encode(['success' => false, 'error' => 'Your request could not be verified. Please refresh the page and try again.']);
        exit;
    } 
    
    if (
        $question1 === '' ||
        $question2 === '' ||
        $question3 === '' ||
        $question4 === '' ||
        $question5 === ''
    ) {
        echo json_encode(['success' => false, 'error' => 'Please provide your response to all required questions.']);
        exit;
    }

    if (
        mb_strlen($question1) > 4000 ||
        mb_strlen($question2) > 4000 ||
        mb_strlen($question3) > 4000 ||
        mb_strlen($question4) > 4000 ||
        mb_strlen($question5) > 6000 ||
        mb_strlen($additionalSuggestion) > 6000
    ) {
        echo json_encode(['success' => false, 'error' => 'One or more responses are too long. Please shorten your response and try again.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $lockQuery = $pdo->prepare("
            SELECT id, full_name, email, feedback_token, feedback_status
            FROM email_send
            WHERE id = :id AND feedback_token = :feedback_token AND detail = 'Successful'
            LIMIT 1 FOR UPDATE
        ");

        $lockQuery->execute([
            ':id' => (int)$feedbackRecord['id'],
            ':feedback_token' => $token
        ]);

        $lockedRecord = $lockQuery->fetch(PDO::FETCH_ASSOC);

        if (!$lockedRecord) {
            throw new Exception('Feedback request could not be verified.');
        }

        $alreadySavedQuery = $pdo->prepare("
            SELECT id FROM feedback_message WHERE email_send_id = :email_send_id LIMIT 1 FOR UPDATE
        ");

        $alreadySavedQuery->execute([
            ':email_send_id' => (int)$lockedRecord['id']
        ]);

        $alreadySaved = $alreadySavedQuery->fetch(PDO::FETCH_ASSOC);

        if ($alreadySaved) {
            $updateAlreadyStatus = $pdo->prepare("
                UPDATE email_send SET feedback_status = 'Submitted', feedback_submitted_at = COALESCE(feedback_submitted_at, NOW()) WHERE id = :id
            ");
            $updateAlreadyStatus->execute([':id' => (int)$lockedRecord['id']]);
            $pdo->commit();

            echo json_encode(['success' => true]);
            exit;
        } else {
            $insertFeedback = $pdo->prepare("
                INSERT INTO feedback_message (
                    email_send_id, full_name, email, question_1, question_2, question_3, question_4, question_5, additional_question_suggestion, detail, created_at
                ) VALUES (
                    :email_send_id, :full_name, :email, :question_1, :question_2, :question_3, :question_4, :question_5, :additional_question_suggestion, 'New', CURRENT_TIMESTAMP
                )
            ");

            $insertFeedback->execute([
                ':email_send_id' => (int)$lockedRecord['id'],
                ':full_name' => (string)$lockedRecord['full_name'],
                ':email' => (string)$lockedRecord['email'],
                ':question_1' => $question1,
                ':question_2' => $question2,
                ':question_3' => $question3,
                ':question_4' => $question4,
                ':question_5' => $question5,
                ':additional_question_suggestion' => $additionalSuggestion !== '' ? $additionalSuggestion : null
            ]);

            $updateSendStatus = $pdo->prepare("
                UPDATE email_send SET feedback_status = 'Submitted', feedback_submitted_at = NOW() WHERE id = :id AND feedback_token = :feedback_token
            ");
            $updateSendStatus->execute([
                ':id' => (int)$lockedRecord['id'],
                ':feedback_token' => $token
            ]);

            $pdo->commit();

            if (function_exists('sendFeedbackThankYouEmail')) {
                try {
                    sendFeedbackThankYouEmail((string)$lockedRecord['email'], (string)$lockedRecord['full_name']);
                } catch (Throwable $mailException) {
                    error_log('Feedback saved, but thank you email failed: ' . $mailException->getMessage());
                }
            }

            echo json_encode(['success' => true]);
            exit;
        }

    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Feedback database insert error: ' . $exception->getMessage());
        echo json_encode(['success' => false, 'error' => 'Database save error: ' . $exception->getMessage()]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Submit your official feedback regarding the International HR Professional Development Training Program.">
    <title>Program Feedback | USA International Experts</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #uiexFeedback,
        #uiexFeedback * {
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        #uiexFeedback {
            --fb-bg: #f5f5f7;
            --fb-card: #ffffff;
            --fb-border: rgba(0, 0, 0, 0.08);
            --fb-text: #1d1d1f;
            --fb-muted: #86868b;
            --fb-primary: #0071e3;
            --fb-primary-hover: #0077ed;
            --fb-success: #1d1d1f;
            --fb-error: #ff3b30;

            width: 100%;
            min-height: 100vh;
            background: var(--fb-bg);
            color: var(--fb-text);
            /* Bütün interfeys üçün Inter şrifti aktiv edildi */
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            line-height: 1.47059;
            position: relative;
            overflow-x: hidden;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #uiexFeedback a {
            color: var(--fb-primary);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        #uiexFeedback a:hover {
            text-decoration: underline;
        }

        #uiexFeedback .fb-page-bg {
            display: none;
        }

        #uiexFeedback .fb-container {
            width: 100%;
            max-width: 1024px;
            margin: 0 auto;
            padding: 0 22px;
        }

        #uiexFeedback .fb-hero {
            padding: 60px 0 30px;
            text-align: center;
            animation: fadeInUp 0.6s cubic-bezier(0.25, 1, 0.5, 1) both;
        }

        #uiexFeedback .fb-title {
            margin: 0;
            color: var(--fb-text);
            font-size: 40px;
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        #uiexFeedback .fb-subtitle {
            max-width: 600px;
            margin: 12px auto 0;
            color: var(--fb-muted);
            font-size: 17px;
            line-height: 1.47059;
            font-weight: 400;
        }

        #uiexFeedback .fb-main-section {
            padding: 20px 0 80px;
            animation: fadeInUp 0.8s cubic-bezier(0.25, 1, 0.5, 1) 0.1s both;
        }

        #uiexFeedback .fb-layout {
            display: grid;
            grid-template-columns: 620px 1fr;
            gap: 40px;
            align-items: start;
        }

        #uiexFeedback .fb-left-column {
            width: 100%;
        }

        #uiexFeedback .fb-card {
            width: 100%;
            background: var(--fb-card);
            border-radius: 22px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--fb-border);
            transition: box-shadow 0.3s ease;
        }

        #uiexFeedback .fb-card-heading {
            margin: 0 0 6px;
            color: var(--fb-text);
            font-size: 22px;
            line-height: 1.2;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        #uiexFeedback .fb-card-text {
            margin: 0 0 28px;
            color: var(--fb-muted);
            font-size: 14px;
            font-weight: 400;
        }

        #uiexFeedback .fb-field {
            margin-bottom: 24px;
        }

        #uiexFeedback .fb-field-divider {
            width: 100%;
            height: 1px;
            margin: 28px 0;
            background: var(--fb-border);
        }

        #uiexFeedback .fb-label {
            display: block;
            margin: 0 0 8px;
            color: var(--fb-text);
            font-size: 14px;
            line-height: 1.4;
            font-weight: 500;
        }

        #uiexFeedback .fb-question-number {
            color: var(--fb-text);
            font-weight: 600;
            padding-right: 2px;
        }

        #uiexFeedback .fb-required {
            color: var(--fb-error);
            margin-left: 2px;
        }

        #uiexFeedback .fb-optional {
            color: var(--fb-muted);
            font-size: 13px;
            font-weight: 400;
            margin-left: 4px;
        }

        #uiexFeedback .fb-control {
            width: 100%;
            height: 46px;
            background: var(--fb-card);
            border: 1px solid #d2d2d7;
            border-radius: 12px;
            outline: none;
            padding: 0 16px;
            color: var(--fb-text);
            font-family: inherit;
            font-size: 15px;
            font-weight: 400;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        #uiexFeedback .fb-control::placeholder {
            color: #b6b6bb;
        }

        #uiexFeedback .fb-control:focus {
            border-color: var(--fb-primary);
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.15);
            transform: translateY(-1px);
        }

        #uiexFeedback .fb-control[readonly] {
            background: #f5f5f7;
            color: #6e6e73;
            border-color: var(--fb-border);
            cursor: not-allowed;
        }

        #uiexFeedback textarea.fb-control {
            height: 94px;
            min-height: 94px;
            padding: 12px 16px;
            resize: vertical;
            line-height: 1.5;
        }

        #uiexFeedback textarea.fb-large {
            height: 115px;
            min-height: 115px;
        }

        #uiexFeedback .fb-submit {
            width: auto;
            min-width: 150px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #ffffff;
            padding: 0 26px;
            height: 46px;
            cursor: pointer;
            font-family: inherit;
            font-size: 15px;
            font-weight: 500;
            border-radius: 23px;
            background: var(--fb-primary);
            border: none;
            box-shadow: 0 4px 12px rgba(0, 113, 227, 0.2);
            transition: background-color 0.2s ease, transform 0.1s ease, box-shadow 0.2s ease;
        }

        #uiexFeedback .fb-submit i {
            font-size: 12px;
            transition: transform 0.2s ease;
        }

        #uiexFeedback .fb-submit:hover {
            background-color: var(--fb-primary-hover);
            box-shadow: 0 6px 16px rgba(0, 113, 227, 0.3);
            color: #ffffff;
            border: none;
        }

        #uiexFeedback .fb-submit:hover i {
            transform: translateX(3px);
        }

        #uiexFeedback .fb-submit:active {
            transform: scale(0.97);
        }

        #uiexFeedback .fb-submit:disabled {
            cursor: not-allowed;
            opacity: .4;
        }

        #uiexFeedback .fb-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 24px;
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.4;
            font-weight: 400;
            animation: fadeInUp 0.4s ease;
        }

        #uiexFeedback .fb-alert i {
            margin-top: 3px;
            font-size: 15px;
        }

        #uiexFeedback .fb-alert-error {
            background: #fff2f1;
            color: var(--fb-error);
            border: 1px solid rgba(255, 59, 48, 0.15);
        }

        .apple-3d-lock-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, #ff3b30, #c61f16);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 26px rgba(255, 59, 48, 0.3), inset 0 -4px 8px rgba(0,0,0,0.15), inset 0 4px 8px rgba(255,255,255,0.25);
            color: #fff;
            font-size: 28px;
        }

        #uiexFeedback .fb-submitted-card {
            width: 100%;
            text-align: center;
            padding: 30px 0;
        }

        #uiexFeedback .fb-submitted-title {
            margin: 0 0 12px;
            color: var(--fb-text);
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        #uiexFeedback .fb-submitted-text {
            margin: 0;
            color: var(--fb-muted);
            font-size: 15px;
            line-height: 1.5;
            font-weight: 400;
        }

        #uiexFeedback .fb-info-block {
            background: var(--fb-card);
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 16px;
            border: 1px solid var(--fb-border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.015);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #uiexFeedback .fb-info-block:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.03);
        }

        #uiexFeedback .fb-info-title {
            margin: 0 0 6px;
            color: var(--fb-text);
            font-size: 15px;
            font-weight: 600;
        }

        #uiexFeedback .fb-info-text {
            margin: 0;
            color: var(--fb-muted);
            font-size: 13px;
            line-height: 1.45;
            font-weight: 400;
        }

        #uiexFeedback .fb-support-card {
            background: none;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
            margin-bottom: 16px;
            width: 100%;
        }

        #uiexFeedback .fb-support-link {
            display: block;
            background: var(--fb-card);
            padding: 24px;
            border-radius: 18px;
            border: 1px solid var(--fb-border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.015);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #uiexFeedback .fb-support-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.04);
            text-decoration: none;
        }

        #uiexFeedback .fb-support-card p {
            margin: 0;
            color: var(--fb-muted);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.45;
        }

        #uiexFeedback .fb-support-card p.small {
            margin-top: 10px;
            color: var(--fb-primary);
            font-size: 13px;
            font-weight: 500;
        }

        #uiexFeedback .fb-support-title {
            margin: 0 0 6px;
            color: var(--fb-text);
            font-size: 15px;
            font-weight: 600;
        }

        /* Alt-Sol Toast Bildiriş üçün də Inter şrifti tətbiq olundu */
        .uiex-toast {
            position: fixed;
            bottom: 24px;
            left: 24px;
            background: #ffffff;
            color: #1d1d1f;
            padding: 16px 22px;
            border-radius: 14px;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 9999;
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 14px;
            font-weight: 500;
            transform: translateY(100px) scale(0.9);
            opacity: 0;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.4s ease;
            overflow: hidden;
        }

        .uiex-toast.show {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .uiex-toast i {
            color: #34c759;
            font-size: 18px;
        }

        .uiex-toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: #0071e3;
            width: 100%;
            transform-origin: left;
        }

        @media (max-width: 1024px) {
            #uiexFeedback .fb-layout {
                grid-template-columns: 1fr;
                gap: 24px;
                max-width: 620px;
                margin: 0 auto;
            }
        }

        @media (max-width: 768px) {
            #uiexFeedback .fb-hero { padding: 44px 0 20px; }
            #uiexFeedback .fb-title { font-size: 32px; }
            #uiexFeedback .fb-subtitle { font-size: 15px; }
            #uiexFeedback .fb-main-section { padding: 10px 0 60px; }
            #uiexFeedback .fb-card { padding: 28px; border-radius: 18px; }
            .uiex-toast { left: 16px; bottom: 16px; right: 16px; }
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/header.php'; ?>

<main id="uiexFeedback">

    <section class="fb-hero">
        <div class="fb-container">
            <h1 class="fb-title">Program feedback</h1>
            <p class="fb-subtitle">
                Share your experience regarding the International HR Professional Development Training Program and help us maintain the highest educational standards.
            </p>
        </div>
    </section>

    <section class="fb-main-section">
        <div class="fb-container">
            <div class="fb-layout">

                <div class="fb-left-column">
                    <section class="fb-card">
                        <h2 class="fb-card-heading">Official feedback form</h2>
                        <p class="fb-card-text">
                            Please provide your answers exactly according to your training experience.
                        </p>

                        <div id="errorAlertContainer">
                            <?php if ($error !== ''): ?>
                                <div class="fb-alert fb-alert-error">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span><?= e($error) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($formAvailable && $feedbackRecord): ?>

                            <form method="POST" id="feedbackForm" autocomplete="on">
                                <input type="hidden" name="feedback_action" value="submit_feedback">
                                <input type="hidden" name="feedback_token" value="<?= e($token) ?>">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                                <div class="fb-field">
                                    <label class="fb-label" for="full_name">Full Name</label>
                                    <input type="text" id="full_name" class="fb-control" value="<?= e($feedbackRecord['full_name'] ?? '') ?>" readonly>
                                </div>

                                <div class="fb-field">
                                    <label class="fb-label" for="email">Email Address</label>
                                    <input type="email" id="email" class="fb-control" value="<?= e($feedbackRecord['email'] ?? '') ?>" readonly>
                                </div>

                                <div class="fb-field-divider"></div>

                                <div class="fb-field">
                                    <label class="fb-label" for="question_1">
                                        <span class="fb-question-number">1.</span>
                                        Are the lessons delivered in accordance with the approved syllabus?
                                        <span class="fb-required">*</span>
                                    </label>
                                    <textarea id="question_1" name="question_1" class="fb-control" maxlength="4000" placeholder="Please write your response..." required><?= e($question1) ?></textarea>
                                </div>

                                <div class="fb-field">
                                    <label class="fb-label" for="question_2">
                                        <span class="fb-question-number">2.</span>
                                        Does the trainer explain the topics in a clear and understandable manner?
                                        <span class="fb-required">*</span>
                                    </label>
                                    <textarea id="question_2" name="question_2" class="fb-control" maxlength="4000" placeholder="Please write your response..." required><?= e($question2) ?></textarea>
                                </div>

                                <div class="fb-field">
                                    <label class="fb-label" for="question_3">
                                        <span class="fb-question-number">3.</span>
                                        Have you been provided with comprehensive information regarding the program?
                                        <span class="fb-required">*</span>
                                    </label>
                                    <textarea id="question_3" name="question_3" class="fb-control" maxlength="4000" placeholder="Please write your response..." required><?= e($question3) ?></textarea>
                                </div>

                                <div class="fb-field">
                                    <label class="fb-label" for="question_4">
                                        <span class="fb-question-number">4.</span>
                                        Are the relevant learning materials shared with you at the end of each session?
                                        <span class="fb-required">*</span>
                                    </label>
                                    <textarea id="question_4" name="question_4" class="fb-control" maxlength="4000" placeholder="Please write your response..." required><?= e($question4) ?></textarea>
                                </div>

                                <div class="fb-field">
                                    <label class="fb-label" for="question_5">
                                        <span class="fb-question-number">5.</span>
                                        How would you evaluate the overall quality of the program and the support provided by the center?
                                        <span class="fb-required">*</span>
                                    </label>
                                    <textarea id="question_5" name="question_5" class="fb-control fb-large" maxlength="6000" placeholder="Please share your overall evaluation..." required><?= e($question5) ?></textarea>
                                </div>

                                <div class="fb-field">
                                    <label class="fb-label" for="additional_question_suggestion">
                                        Additional questions or suggestions
                                        <span class="fb-optional">(optional)</span>
                                    </label>
                                    <textarea id="additional_question_suggestion" name="additional_question_suggestion" class="fb-control fb-large" maxlength="6000" placeholder="Do you have any additional questions or suggestions you would like to share with us?"><?= e($additionalSuggestion) ?></textarea>
                                </div>

                                <button type="submit" name="submit_feedback" class="fb-submit" id="submitFeedbackBtn">
                                    <span class="button-text">Submit feedback</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </form>

                        <?php elseif ($linkClosed): ?>

                            <div class="fb-submitted-card">
                                <div class="apple-3d-lock-icon">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <h3 class="fb-submitted-title">This link is closed</h3>
                                <p class="fb-submitted-text">
                                    This feedback link is not assigned to you. Please open the personal feedback link sent to your registered email address.
                                </p>
                            </div>

                        <?php else: ?>

                            <div class="fb-submitted-card">
                                <div class="apple-3d-lock-icon">
                                    <i class="fa-solid fa-link"></i>
                                </div>
                                <h3 class="fb-submitted-title">Feedback link required</h3>
                                <p class="fb-submitted-text">
                                    Please open the personal feedback link sent to your registered email address.
                                </p>
                            </div>

                        <?php endif; ?>
                    </section>
                </div>

                <aside class="fb-info">
                    <div class="fb-info-block">
                        <h3 class="fb-info-title">Program</h3>
                        <p class="fb-info-text">
                            International Human Resources Professional Development Training Program
                        </p>
                    </div>

                    <div class="fb-info-block">
                        <h3 class="fb-info-title">Official representation</h3>
                        <p class="fb-info-text">
                            The program is organized by HR ACADEMY, our official representative in Azerbaijan.
                        </p>
                    </div>

                    <div class="fb-info-block">
                        <h3 class="fb-info-title">Your response</h3>
                        <p class="fb-info-text">
                            Your feedback helps us monitor educational quality, trainer delivery and participant support standards.
                        </p>
                    </div>

                    <div class="fb-support-card">
                        <a class="fb-support-link" href="mailto:info@usainternationalexperts.com">
                            <h3 class="fb-support-title">Need support?</h3>
                            <p>If you experience any issue with this feedback form, please contact our support team.</p>
                            <p class="small">info@usainternationalexperts.com</p>
                        </a>
                    </div>
                </aside>

            </div>
        </div>
    </section>

</main>

<div id="uiexToast" class="uiex-toast">
    <i class="fa-solid fa-circle-check"></i>
    <span>Feedback submitted successfully!</span>
    <div id="uiexToastProgress" class="uiex-toast-progress"></div>
</div>

<?php include __DIR__ . '/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('feedbackForm');
    const button = document.getElementById('submitFeedbackBtn');
    const errorAlertContainer = document.getElementById('errorAlertContainer');
    const toast = document.getElementById('uiexToast');
    const toastProgress = document.getElementById('uiexToastProgress');

    if (form && button) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            button.disabled = true;
            button.querySelector('.button-text').textContent = 'Submitting...';
            button.querySelector('i').className = 'fa-solid fa-spinner fa-spin';
            errorAlertContainer.innerHTML = '';

            const formData = new FormData(form);

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toast.classList.add('show');
                    
                    const duration = 6000; 
                    let startTime = null;

                    function animateProgress(timestamp) {
                        if (!startTime) startTime = timestamp;
                        const elapsed = timestamp - startTime;
                        
                        const progress = Math.max(0, 100 - (elapsed / duration) * 100);
                        toastProgress.style.transform = `scaleX(${progress / 100})`;

                        if (elapsed < duration) {
                            requestAnimationFrame(animateProgress);
                        } else {
                            toast.classList.remove('show');
                            window.location.href = 'https://www.usainternationalexperts.com/';
                        }
                    }
                    requestAnimationFrame(animateProgress);

                } else {
                    button.disabled = false;
                    button.querySelector('.button-text').textContent = 'Submit feedback';
                    button.querySelector('i').className = 'fa-solid fa-arrow-right';
                    
                    errorAlertContainer.innerHTML = `
                        <div class="fb-alert fb-alert-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>${data.error || 'An error occurred.'}</span>
                        </div>
                    `;
                }
            })
            .catch(err => {
                button.disabled = false;
                button.querySelector('.button-text').textContent = 'Submit feedback';
                button.querySelector('i').className = 'fa-solid fa-arrow-right';
                
                errorAlertContainer.innerHTML = `
                    <div class="fb-alert fb-alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Connection error. Please try again.</span>
                    </div>
                `;
            });
        });
    }
});
</script>

</body>
</html>