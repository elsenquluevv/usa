<?php
session_start();

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "config/db.php";

$current_page = basename($_SERVER['PHP_SELF']);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function formatDateTimeAz($date) {
    if (!$date) {
        return '-';
    }

    $time = strtotime($date);

    if (!$time) {
        return e($date);
    }

    return date('d.m.Y H:i', $time);
}

/*
|--------------------------------------------------------------------------
| CSRF təhlükəsizlik tokeni
|--------------------------------------------------------------------------
*/
if (empty($_SESSION['email_send_csrf_token'])) {
    $_SESSION['email_send_csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['email_send_csrf_token'];

/*
|--------------------------------------------------------------------------
| Flash bildiriş
|--------------------------------------------------------------------------
*/
$flash = $_SESSION['email_send_flash'] ?? null;
unset($_SESSION['email_send_flash']);

/*
|--------------------------------------------------------------------------
| Email mesaj şablonunu yükləyirik
|--------------------------------------------------------------------------
*/
$emailTemplateReady = false;
$emailMessageFile = __DIR__ . '/email_message.php';

if (file_exists($emailMessageFile)) {
    require_once $emailMessageFile;

    if (
        function_exists('getFeedbackEmailHtml') &&
        function_exists('getFeedbackEmailSubject')
    ) {
        $emailTemplateReady = true;
    }
}

/*
|--------------------------------------------------------------------------
| Silmə əməliyyatı
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_email') {

    $postedToken = $_POST['csrf_token'] ?? '';
    $deleteId = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);

    if (!$deleteId || !hash_equals($csrfToken, $postedToken)) {
        $_SESSION['email_send_flash'] = [
            'type' => 'danger',
            'message' => 'Silmə əməliyyatı yerinə yetirilmədi.'
        ];

        header("Location: email-send.php");
        exit;
    }

    try {
        $delete = $pdo->prepare("DELETE FROM email_send WHERE id = :id");
        $delete->execute([':id' => $deleteId]);

        if ($delete->rowCount() > 0) {
            $_SESSION['email_send_flash'] = [
                'type' => 'success',
                'message' => 'Email göndəriş qeydi uğurla silindi.'
            ];
        } else {
            $_SESSION['email_send_flash'] = [
                'type' => 'danger',
                'message' => 'Silinəcək qeyd tapılmadı.'
            ];
        }

    } catch (PDOException $exception) {
        $_SESSION['email_send_flash'] = [
            'type' => 'danger',
            'message' => 'Qeyd silinərkən xəta baş verdi.'
        ];
    }

    header("Location: email-send.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Yeni məlumat bazaya daxil olanda Gmail vasitəsilə bildiriş göndərilməsi
|--------------------------------------------------------------------------
*/
try {
    // Son göndərilən qeydin ID-sini sessiyada saxlayıb yoxlayırıq ki, təkrarlanma və hər səhifə yenilənəndə dublikat email getməsin
    $lastRecordStmt = $pdo->query("SELECT id, full_name, email FROM email_send ORDER BY id DESC LIMIT 1");
    $lastRecord = $lastRecordStmt->fetch(PDO::FETCH_ASSOC);

    if ($lastRecord) {
        $lastRecordId = $lastRecord['id'];
        $lastRecordName = $lastRecord['full_name'];
        $lastRecordEmail = $lastRecord['email'];

        if (!isset($_SESSION['last_notified_email_id']) || $_SESSION['last_notified_email_id'] < $lastRecordId) {
            $to = "quliyevelsen2006@gmail.com";
            $subject = "Bazaya yeni melumat daxil oldu";
            $message = "Bazaya yeni melumat daxil oldu.\n\nAd Soyad: " . $lastRecordName . "\nEmail: " . $lastRecordEmail . "\nRecord ID: #" . $lastRecordId;
            $headers = "From: no-reply@" . $_SERVER['HTTP_HOST'] . "\r\n" .
                       "Reply-To: no-reply@" . $_SERVER['HTTP_HOST'] . "\r\n" .
                       "Content-Type: text/plain; charset=UTF-8\r\n" .
                       "X-Mailer: PHP/" . phpversion();

            if (mail($to, $subject, $message, $headers)) {
                $_SESSION['last_notified_email_id'] = $lastRecordId;
            }
        }
    }
} catch (Exception $e) {
    // Səhifənin çökməməsi üçün xətaları sakitcə keçirik
}

/*
|--------------------------------------------------------------------------
| Email göndəriş tarixçəsi + feedback cavabları
|--------------------------------------------------------------------------
*/
$stmt = $pdo->query("
    SELECT
        es.*,
        fm.id AS feedback_message_id,
        fm.question_1,
        fm.question_2,
        fm.question_3,
        fm.question_4,
        fm.question_5,
        fm.additional_question_suggestion,
        fm.detail AS feedback_message_detail,
        fm.created_at AS feedback_created_at
    FROM email_send es
    LEFT JOIN feedback_message fm ON fm.email_send_id = es.id
    ORDER BY es.id DESC
");

$emailSends = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Statistik məlumatlar
|--------------------------------------------------------------------------
*/
$totalEmails = count($emailSends);
$successfulEmails = 0;
$failedEmails = 0;
$submittedFeedbacks = 0;

foreach ($emailSends as $emailRow) {
    if (($emailRow['detail'] ?? '') === 'Successful') {
        $successfulEmails++;
    }

    if (($emailRow['detail'] ?? '') === 'Failed') {
        $failedEmails++;
    }

    if (!empty($emailRow['feedback_message_id'])) {
        $submittedFeedbacks++;
    }
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Send List | Premium Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap4.min.css">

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
            --green-soft: rgba(22, 163, 74, 0.10);
            --red: #ef4444;
            --red-soft: rgba(239, 68, 68, 0.10);
            --info: #0891b2;
            --info-soft: rgba(8, 145, 178, 0.10);
            --purple: #7c3aed;
            --purple-soft: rgba(124, 58, 237, 0.10);
            --orange: #f97316;
            --orange-soft: rgba(249, 115, 22, 0.10);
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
            padding-bottom: 30px;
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

        .btn-add {
            height: 42px;
            padding: 0 17px;
            border-radius: 12px;
            background: var(--primary);
            color: #ffffff !important;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.22);
            transition: 0.2s ease;
        }

        .btn-add:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            color: #ffffff !important;
        }

        .page-alert {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .page-alert.success {
            color: var(--green);
            background: var(--green-soft);
            border: 1px solid rgba(22, 163, 74, 0.16);
        }

        .page-alert.danger {
            color: var(--red);
            background: var(--red-soft);
            border: 1px solid rgba(239, 68, 68, 0.16);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 18px 19px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-icon.total {
            background: rgba(37, 99, 235, 0.10);
            color: var(--primary);
        }

        .stat-icon.success {
            background: var(--green-soft);
            color: var(--green);
        }

        .stat-icon.failed {
            background: var(--red-soft);
            color: var(--red);
        }

        .stat-icon.feedback {
            background: var(--purple-soft);
            color: var(--purple);
        }

        .stat-info span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .stat-info strong {
            display: block;
            color: var(--text);
            font-size: 23px;
            line-height: 1;
            font-weight: 800;
        }

        .clean-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .clean-card-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .clean-card-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: var(--text);
        }

        .clean-card-header span {
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .record-count {
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary) !important;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 12px !important;
            font-weight: 700 !important;
            white-space: nowrap;
        }

        .clean-card-body {
            padding: 20px;
        }

        .table {
            margin-bottom: 0 !important;
        }

        .table thead th {
            border-top: none !important;
            border-bottom: 1px solid var(--border) !important;
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.25px;
            white-space: nowrap;
            background: #f8fafc;
            padding: 13px 14px !important;
        }

        .table tbody td {
            vertical-align: middle !important;
            padding: 14px !important;
            border-color: var(--border) !important;
            color: var(--text);
            font-size: 13px;
        }

        .table-hover tbody tr:hover {
            background: #f8fafc;
        }

        .participant-box {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .participant-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 14px;
            background: rgba(37, 99, 235, 0.09);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .participant-name {
            font-weight: 800;
            color: var(--text);
            margin-bottom: 3px;
        }

        .participant-id {
            color: var(--muted);
            font-size: 11.5px;
            font-weight: 600;
        }

        .email-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.12);
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge.successful {
            background: var(--green-soft);
            color: var(--green);
        }

        .status-badge.failed {
            background: var(--red-soft);
            color: var(--red);
        }

        .date-text {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 7px;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .action-btn.view {
            background: var(--info);
        }

        .action-btn.view:hover {
            background: #0e7490;
        }

        .action-btn.feedback {
            background: var(--purple);
        }

        .action-btn.feedback:hover {
            background: #6d28d9;
        }

        .action-btn.feedback-disabled {
            background: #cbd5e1;
            color: #64748b;
            cursor: not-allowed;
        }

        .action-btn.feedback-disabled:hover {
            transform: none;
        }

        .action-btn.delete {
            background: var(--red);
        }

        .action-btn.delete:hover {
            background: #dc2626;
        }

        .action-btn.share {
            background: #0f766e;
        }

        .action-btn.share:hover {
            background: #115e59;
        }

        .empty-box {
            border: 1px dashed var(--border);
            background: #f8fafc;
            border-radius: 16px;
            padding: 42px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .empty-box i {
            display: block;
            font-size: 34px;
            margin-bottom: 12px;
            color: var(--primary);
        }

        .dataTables_wrapper .row:first-child {
            align-items: center;
            margin-bottom: 10px;
        }

        .dataTables_length label,
        .dataTables_filter label,
        .dataTables_info {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .dataTables_length select,
        .dataTables_filter input {
            border-radius: 10px !important;
            border: 1px solid var(--border) !important;
            height: 36px;
            font-size: 13px;
            box-shadow: none !important;
        }

        .dataTables_filter input {
            padding: 6px 10px;
        }

        .dataTables_filter input:focus,
        .dataTables_length select:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10) !important;
        }

        .page-link {
            border-radius: 9px !important;
            margin: 0 2px;
            border-color: var(--border) !important;
            color: var(--primary) !important;
            font-size: 12px;
            font-weight: 700;
        }

        .page-item.active .page-link {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #ffffff !important;
        }

        .custom-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.30);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
        }

        .custom-modal-overlay.show {
            display: flex;
        }

        .custom-modal {
            width: 100%;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.18);
            overflow: hidden;
            animation: modalShow 0.20s ease;
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.985);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .view-modal {
            max-width: 780px;
            max-height: calc(100vh - 34px);
            display: flex;
            flex-direction: column;
        }

        .feedback-modal {
            max-width: 860px;
            max-height: calc(100vh - 34px);
            display: flex;
            flex-direction: column;
        }

        .view-modal-header {
            flex-shrink: 0;
            padding: 13px 15px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .view-modal-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .view-modal-icon {
            width: 37px;
            height: 37px;
            border-radius: 11px;
            background: var(--info-soft);
            color: var(--info);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .view-modal-icon.feedback {
            background: var(--purple-soft);
            color: var(--purple);
        }

        .view-modal-title h3 {
            margin: 0 0 2px;
            font-size: 15px;
            color: var(--text);
            font-weight: 800;
        }

        .view-modal-title p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
        }

        .modal-close-btn {
            width: 33px;
            height: 33px;
            border: none;
            border-radius: 10px;
            background: #f3f4f6;
            color: #64748b;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .modal-close-btn:hover {
            background: #e5e7eb;
            color: var(--text);
        }

        .view-modal-info {
            flex-shrink: 0;
            padding: 10px 14px;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .info-chip {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 7px 9px;
            display: flex;
            align-items: center;
            gap: 7px;
            min-height: 37px;
        }

        .info-chip i {
            color: var(--primary);
            font-size: 11px;
        }

        .info-chip-content span {
            display: block;
            font-size: 9px;
            color: var(--muted);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.35px;
        }

        .info-chip-content strong {
            display: block;
            margin-top: 1px;
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        .modal-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 2px;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
        }

        .modal-status.successful {
            color: var(--green);
            background: var(--green-soft);
        }

        .modal-status.failed {
            color: var(--red);
            background: var(--red-soft);
        }

        .message-frame-wrap {
            flex: 1;
            min-height: 0;
            padding: 10px;
            background: #eef2f7;
            overflow: hidden;
        }

        .message-frame {
            display: block;
            width: 100%;
            height: 400px;
            max-height: calc(100vh - 175px);
            border: 0;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }

        .feedback-answer-wrap {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            background: #eef2f7;
            padding: 14px;
        }

        .feedback-answer-grid {
            display: grid;
            gap: 12px;
        }

        .feedback-answer-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 5px 14px rgba(15, 23, 42, 0.04);
        }

        .feedback-question {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 9px;
            color: var(--text);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.5;
        }

        .feedback-question-number {
            width: 25px;
            height: 25px;
            min-width: 25px;
            border-radius: 9px;
            background: var(--purple-soft);
            color: var(--purple);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
        }

        .feedback-answer {
            color: #334155;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 12px 13px;
            font-size: 13px;
            line-height: 1.7;
            font-weight: 500;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .feedback-empty-answer {
            color: var(--muted);
            font-style: italic;
        }

        .delete-modal {
            max-width: 365px;
            padding: 28px 23px 22px;
            text-align: center;
        }

        .delete-modal-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 17px;
            border-radius: 50%;
            background: var(--red-soft);
            color: var(--red);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .delete-modal h3 {
            margin: 0 0 8px;
            font-size: 19px;
            font-weight: 800;
            color: var(--text);
        }

        .delete-modal p {
            margin: 0 0 22px;
            font-size: 13px;
            line-height: 1.65;
            color: var(--muted);
        }

        .delete-person-name {
            color: var(--text);
            font-weight: 700;
        }

        .delete-buttons {
            display: flex;
            gap: 9px;
        }

        .btn-cancel,
        .btn-confirm-delete {
            flex: 1;
            height: 44px;
            border-radius: 11px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .btn-cancel {
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--text);
        }

        .btn-cancel:hover {
            background: #f8fafc;
        }

        .btn-confirm-delete {
            border: none;
            background: var(--red);
            color: #ffffff;
        }

        .btn-confirm-delete:hover {
            background: #dc2626;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(180px, 1fr));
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

            .btn-add {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .clean-card {
                border-radius: 17px;
            }

            .clean-card-header {
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
            }

            .clean-card-body {
                padding: 16px;
            }

            .dataTables_wrapper .row:first-child > div {
                width: 100%;
                max-width: 100%;
                flex: 0 0 100%;
            }

            .dataTables_length,
            .dataTables_filter {
                text-align: left !important;
            }

            .dataTables_filter label {
                width: 100%;
            }

            .dataTables_filter input {
                width: 100% !important;
                margin-left: 0 !important;
                margin-top: 6px;
            }

            .view-modal,
            .feedback-modal {
                max-width: 680px;
            }

            .info-chip {
                flex: 1 1 calc(50% - 8px);
            }

            .message-frame {
                height: calc(100vh - 225px);
                max-height: 400px;
            }

            table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before,
            table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control:before {
                background-color: var(--primary) !important;
                border: none !important;
                box-shadow: none !important;
                top: 50% !important;
                transform: translateY(-50%);
            }
        }

        @media (max-width: 575.98px) {
            .table thead th {
                font-size: 11px;
            }

            .table tbody td {
                font-size: 12.5px;
            }

            .participant-name {
                font-size: 13px;
            }

            .participant-id {
                font-size: 11px;
            }

            .email-badge,
            .status-badge {
                font-size: 11.5px;
            }

            .action-buttons {
                justify-content: flex-start;
                margin-top: 6px;
            }

            .custom-modal-overlay {
                padding: 10px;
            }

            .view-modal,
            .feedback-modal {
                max-height: calc(100vh - 20px);
                border-radius: 15px;
            }

            .view-modal-header {
                padding: 11px 12px;
            }

            .view-modal-info {
                padding: 8px;
                gap: 6px;
            }

            .info-chip {
                flex: 1 1 100%;
                padding: 6px 8px;
            }

            .message-frame-wrap {
                padding: 7px;
            }

            .message-frame {
                height: calc(100vh - 270px);
                max-height: none;
            }

            .feedback-answer-wrap {
                padding: 9px;
            }

            .delete-modal {
                padding: 25px 20px 20px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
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
                    <h1>Email Send List</h1>
                    <p>İştirakçılara göndərilən feedback email-lərinin tarixçəsi.</p>
                </div>
            </div>

            <a href="email_send.add.php" class="btn-add">
                <i class="fa-solid fa-plus-circle"></i>
                Yeni Email Göndər
            </a>
        </div>

        <?php if (is_array($flash)): ?>
            <div class="page-alert <?= e($flash['type'] ?? 'danger') ?>">
                <?php if (($flash['type'] ?? '') === 'success'): ?>
                    <i class="fa-solid fa-circle-check"></i>
                <?php else: ?>
                    <i class="fa-solid fa-circle-exclamation"></i>
                <?php endif; ?>

                <span><?= e($flash['message'] ?? '') ?></span>
            </div>
        <?php endif; ?>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fa-regular fa-paper-plane"></i>
                </div>

                <div class="stat-info">
                    <span>Ümumi göndəriş</span>
                    <strong><?= e($totalEmails) ?></strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="stat-info">
                    <span>Uğurlu göndəriş</span>
                    <strong><?= e($successfulEmails) ?></strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon failed">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>

                <div class="stat-info">
                    <span>Uğursuz göndəriş</span>
                    <strong><?= e($failedEmails) ?></strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon feedback">
                    <i class="fa-regular fa-comments"></i>
                </div>

                <div class="stat-info">
                    <span>Gələn cavab</span>
                    <strong><?= e($submittedFeedbacks) ?></strong>
                </div>
            </div>

        </div>

        <div class="clean-card">
            <div class="clean-card-header">
                <div>
                    <h2>Göndərilən email-lər</h2>
                    <span>Bütün feedback email göndərişləri və cavablar burada göstərilir.</span>
                </div>

                <span class="record-count">
                    <?= e($totalEmails) ?> qeyd
                </span>
            </div>

            <div class="clean-card-body">

                <?php if (empty($emailSends)): ?>

                    <div class="empty-box">
                        <i class="fa-regular fa-envelope-open"></i>
                        Hələ heç bir email göndərilməyib.
                    </div>

                <?php else: ?>

                    <table id="emailSendTable" class="table table-hover dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>İştirakçı</th>
                                <th>Email ünvanı</th>
                                <th>Detail</th>
                                <th>Göndərilmə tarixi</th>
                                <th class="text-right">Əməliyyat</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($emailSends as $row): ?>
                                <?php
                                    $isSuccessful = (($row['detail'] ?? '') === 'Successful');
                                    $hasFeedback = !empty($row['feedback_message_id']);

                                    if ($emailTemplateReady) {
                                        $modalEmailHtml = getFeedbackEmailHtml($row['full_name'] ?? '');
                                    } else {
                                        $modalEmailHtml = '
                                            <div style="font-family:Arial,sans-serif;padding:40px;color:#b42318;text-align:center;">
                                                <strong>Email şablonu tapılmadı.</strong><br><br>
                                                email_message.php faylını yoxlayın.
                                            </div>
                                        ';
                                    }
                                ?>

                                <tr>
                                    <td>
                                        <div class="participant-box">
                                            <div class="participant-avatar">
                                                <i class="fa-regular fa-user"></i>
                                            </div>

                                            <div>
                                                <div class="participant-name">
                                                    <?= e($row['full_name'] ?? '-') ?>
                                                </div>

                                                <div class="participant-id">
                                                    Record #<?= e($row['id'] ?? '-') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="email-badge">
                                            <i class="fa-regular fa-envelope"></i>
                                            <?= e($row['email'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($isSuccessful): ?>
                                            <span class="status-badge successful">
                                                <i class="fa-solid fa-circle-check"></i>
                                                Successful
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge failed">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                Failed
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td data-order="<?= !empty($row['created_at']) ? strtotime($row['created_at']) : 0 ?>">
                                        <span class="date-text">
                                            <i class="fa-regular fa-calendar"></i>
                                            <?= e(formatDateTimeAz($row['created_at'] ?? null)) ?>
                                        </span>
                                    </td>

                                    <td class="text-right">
                                        <div class="action-buttons">

                                            <button type="button"
                                                    class="action-btn view js-view-email"
                                                    title="Email mesajına bax"
                                                    data-name="<?= e($row['full_name'] ?? '-') ?>"
                                                    data-email="<?= e($row['email'] ?? '-') ?>"
                                                    data-detail="<?= e($row['detail'] ?? '-') ?>"
                                                    data-date="<?= e(formatDateTimeAz($row['created_at'] ?? null)) ?>"
                                                    data-html="<?= e(base64_encode($modalEmailHtml)) ?>">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>

                                            <?php if ($hasFeedback): ?>
                                                <button type="button"
                                                        class="action-btn feedback js-view-feedback"
                                                        title="Cavablara bax"
                                                        data-name="<?= e($row['full_name'] ?? '-') ?>"
                                                        data-email="<?= e($row['email'] ?? '-') ?>"
                                                        data-date="<?= e(formatDateTimeAz($row['feedback_created_at'] ?? null)) ?>"
                                                        data-q1="<?= e($row['question_1'] ?? '') ?>"
                                                        data-q2="<?= e($row['question_2'] ?? '') ?>"
                                                        data-q3="<?= e($row['question_3'] ?? '') ?>"
                                                        data-q4="<?= e($row['question_4'] ?? '') ?>"
                                                        data-q5="<?= e($row['question_5'] ?? '') ?>"
                                                        data-suggestion="<?= e($row['additional_question_suggestion'] ?? '') ?>">
                                                    <i class="fa-regular fa-comments"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button"
                                                        class="action-btn feedback-disabled"
                                                        title="Bu şəxs hələ cavab yazmayıb"
                                                        disabled>
                                                    <i class="fa-regular fa-comment-dots"></i>
                                                </button>
                                            <?php endif; ?>

                                            <button type="button"
                                                    class="action-btn delete js-delete-email"
                                                    title="Sil"
                                                    data-id="<?= e($row['id'] ?? '') ?>"
                                                    data-name="<?= e($row['full_name'] ?? '-') ?>">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>

                                            <button type="button"
                                                    class="action-btn share js-share-feedback"
                                                    title="Paylaş"
                                                    data-name="<?= e($row['full_name'] ?? '-') ?>"
                                                    data-email="<?= e($row['email'] ?? '-') ?>"
                                                    data-record="<?= e($row['id'] ?? '-') ?>"
                                                    data-send-date="<?= e(formatDateTimeAz($row['created_at'] ?? null)) ?>"
                                                    data-feedback-date="<?= e(formatDateTimeAz($row['feedback_created_at'] ?? null)) ?>"
                                                    data-status="<?= e($row['detail'] ?? '-') ?>"
                                                    data-has-feedback="<?= $hasFeedback ? '1' : '0' ?>"
                                                    data-q1="<?= e($row['question_1'] ?? '') ?>"
                                                    data-q2="<?= e($row['question_2'] ?? '') ?>"
                                                    data-q3="<?= e($row['question_3'] ?? '') ?>"
                                                    data-q4="<?= e($row['question_4'] ?? '') ?>"
                                                    data-q5="<?= e($row['question_5'] ?? '') ?>"
                                                    data-suggestion="<?= e($row['additional_question_suggestion'] ?? '') ?>">
                                                <i class="fa-solid fa-share-nodes"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>

</div>

<!-- View Email Modal -->
<div class="custom-modal-overlay" id="viewModalOverlay">
    <div class="custom-modal view-modal">

        <div class="view-modal-header">
            <div class="view-modal-title">
                <div class="view-modal-icon">
                    <i class="fa-regular fa-envelope-open"></i>
                </div>

                <div>
                    <h3>Göndərilən Mesaj</h3>
                    <p>Email məzmunu və göndərilmə detalları</p>
                </div>
            </div>

            <button type="button" class="modal-close-btn js-close-view">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="view-modal-info">

            <div class="info-chip">
                <i class="fa-regular fa-user"></i>

                <div class="info-chip-content">
                    <span>İştirakçı</span>
                    <strong id="modalName">-</strong>
                </div>
            </div>

            <div class="info-chip">
                <i class="fa-regular fa-envelope"></i>

                <div class="info-chip-content">
                    <span>Email</span>
                    <strong id="modalEmail">-</strong>
                </div>
            </div>

            <div class="info-chip">
                <i class="fa-regular fa-calendar"></i>

                <div class="info-chip-content">
                    <span>Tarix</span>
                    <strong id="modalDate">-</strong>
                </div>
            </div>

            <div class="info-chip">
                <i class="fa-solid fa-circle-info"></i>

                <div class="info-chip-content">
                    <span>Status</span>
                    <div id="modalStatus" class="modal-status successful">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Successful</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="message-frame-wrap">
            <iframe id="messageFrame"
                    class="message-frame"
                    title="Göndərilən email görünüşü"
                    sandbox="">
            </iframe>
        </div>

    </div>
</div>

<!-- Feedback Answers Modal -->
<div class="custom-modal-overlay" id="feedbackModalOverlay">
    <div class="custom-modal feedback-modal">

        <div class="view-modal-header">
            <div class="view-modal-title">
                <div class="view-modal-icon feedback">
                    <i class="fa-regular fa-comments"></i>
                </div>

                <div>
                    <h3>Feedback cavabları</h3>
                    <p>İştirakçının formda yazdığı cavablar</p>
                </div>
            </div>

            <button type="button" class="modal-close-btn js-close-feedback">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="view-modal-info">

            <div class="info-chip">
                <i class="fa-regular fa-user"></i>

                <div class="info-chip-content">
                    <span>İştirakçı</span>
                    <strong id="feedbackModalName">-</strong>
                </div>
            </div>

            <div class="info-chip">
                <i class="fa-regular fa-envelope"></i>

                <div class="info-chip-content">
                    <span>Email</span>
                    <strong id="feedbackModalEmail">-</strong>
                </div>
            </div>

            <div class="info-chip">
                <i class="fa-regular fa-calendar"></i>

                <div class="info-chip-content">
                    <span>Cavab tarixi</span>
                    <strong id="feedbackModalDate">-</strong>
                </div>
            </div>

            <div class="info-chip">
                <i class="fa-solid fa-circle-check"></i>

                <div class="info-chip-content">
                    <span>Status</span>
                    <strong>Submitted</strong>
                </div>
            </div>

        </div>

        <div class="feedback-answer-wrap">
            <div class="feedback-answer-grid">

                <div class="feedback-answer-card">
                    <div class="feedback-question">
                        <span class="feedback-question-number">1</span>
                        <span>Are the lessons delivered in accordance with the approved syllabus?</span>
                    </div>
                    <div class="feedback-answer" id="feedbackAnswer1">-</div>
                </div>

                <div class="feedback-answer-card">
                    <div class="feedback-question">
                        <span class="feedback-question-number">2</span>
                        <span>Does the trainer explain the topics in a clear and understandable manner?</span>
                    </div>
                    <div class="feedback-answer" id="feedbackAnswer2">-</div>
                </div>

                <div class="feedback-answer-card">
                    <div class="feedback-question">
                        <span class="feedback-question-number">3</span>
                        <span>Have you been provided with comprehensive information regarding the program?</span>
                    </div>
                    <div class="feedback-answer" id="feedbackAnswer3">-</div>
                </div>

                <div class="feedback-answer-card">
                    <div class="feedback-question">
                        <span class="feedback-question-number">4</span>
                        <span>Are the relevant learning materials shared with you at the end of each session?</span>
                    </div>
                    <div class="feedback-answer" id="feedbackAnswer4">-</div>
                </div>

                <div class="feedback-answer-card">
                    <div class="feedback-question">
                        <span class="feedback-question-number">5</span>
                        <span>How would you evaluate the overall quality of the program and the support provided by the center?</span>
                    </div>
                    <div class="feedback-answer" id="feedbackAnswer5">-</div>
                </div>

                <div class="feedback-answer-card">
                    <div class="feedback-question">
                        <span class="feedback-question-number">+</span>
                        <span>Additional questions or suggestions</span>
                    </div>
                    <div class="feedback-answer" id="feedbackSuggestion">-</div>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="custom-modal-overlay" id="deleteModalOverlay">
    <div class="custom-modal delete-modal">

        <div class="delete-modal-icon">
            <i class="fa-solid fa-trash-can"></i>
        </div>

        <h3>Qeydi silmək istəyirsiniz?</h3>

        <p>
            <span class="delete-person-name" id="deletePersonName">-</span>
            üçün yaradılmış email göndəriş qeydi birdəfəlik silinəcək.
        </p>

        <form method="POST" action="" id="deleteForm">
            <input type="hidden" name="action" value="delete_email">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="delete_id" id="deleteId" value="">

            <div class="delete-buttons">
                <button type="button" class="btn-cancel js-close-delete">
                    Ləğv et
                </button>

                <button type="submit" class="btn-confirm-delete">
                    Sil
                </button>
            </div>
        </form>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive@2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs4@2.4.1/js/responsive.bootstrap4.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if ($('#emailSendTable').length) {
        $('#emailSendTable').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[3, "desc"]],
            pageLength: 10,
            columnDefs: [
                {
                    targets: 4,
                    orderable: false,
                    searchable: false
                }
            ],
            language: {
                search: "Axtar:",
                lengthMenu: "_MENU_ nəticə göstər",
                info: "_TOTAL_ nəticədən _START_ - _END_ arası göstərilir",
                infoEmpty: "Nəticə yoxdur",
                infoFiltered: "(_MAX_ nəticə içindən seçildi)",
                zeroRecords: "Uyğun nəticə tapılmadı",
                emptyTable: "Cədvəldə məlumat yoxdur",
                paginate: {
                    first: "İlk",
                    last: "Son",
                    next: "Növbəti",
                    previous: "Əvvəlki"
                }
            }
        });
    }

    const body = document.body;

    const viewModalOverlay = document.getElementById('viewModalOverlay');
    const feedbackModalOverlay = document.getElementById('feedbackModalOverlay');
    const deleteModalOverlay = document.getElementById('deleteModalOverlay');

    const modalName = document.getElementById('modalName');
    const modalEmail = document.getElementById('modalEmail');
    const modalDate = document.getElementById('modalDate');
    const modalStatus = document.getElementById('modalStatus');
    const messageFrame = document.getElementById('messageFrame');

    const feedbackModalName = document.getElementById('feedbackModalName');
    const feedbackModalEmail = document.getElementById('feedbackModalEmail');
    const feedbackModalDate = document.getElementById('feedbackModalDate');

    const feedbackAnswer1 = document.getElementById('feedbackAnswer1');
    const feedbackAnswer2 = document.getElementById('feedbackAnswer2');
    const feedbackAnswer3 = document.getElementById('feedbackAnswer3');
    const feedbackAnswer4 = document.getElementById('feedbackAnswer4');
    const feedbackAnswer5 = document.getElementById('feedbackAnswer5');
    const feedbackSuggestion = document.getElementById('feedbackSuggestion');

    const deleteId = document.getElementById('deleteId');
    const deletePersonName = document.getElementById('deletePersonName');

    function base64ToUtf8(base64Value) {
        const binary = atob(base64Value);
        const bytes = Uint8Array.from(binary, function (character) {
            return character.charCodeAt(0);
        });

        return new TextDecoder('utf-8').decode(bytes);
    }

    function openOverlay(overlay) {
        overlay.classList.add('show');
        body.classList.add('modal-open-custom');
    }

    function closeOverlay(overlay) {
        overlay.classList.remove('show');

        if (
            !viewModalOverlay.classList.contains('show') &&
            !feedbackModalOverlay.classList.contains('show') &&
            !deleteModalOverlay.classList.contains('show')
        ) {
            body.classList.remove('modal-open-custom');
        }
    }

    function setAnswer(element, value) {
        const cleanValue = (value || '').trim();

        if (cleanValue === '') {
            element.textContent = 'No answer provided.';
            element.classList.add('feedback-empty-answer');
        } else {
            element.textContent = cleanValue;
            element.classList.remove('feedback-empty-answer');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Email mesaj modalı
    |--------------------------------------------------------------------------
    */
    document.addEventListener('click', function (event) {
        const viewButton = event.target.closest('.js-view-email');

        if (!viewButton) {
            return;
        }

        const detail = viewButton.dataset.detail || 'Failed';

        modalName.textContent = viewButton.dataset.name || '-';
        modalEmail.textContent = viewButton.dataset.email || '-';
        modalDate.textContent = viewButton.dataset.date || '-';

        if (detail === 'Successful') {
            modalStatus.className = 'modal-status successful';
            modalStatus.innerHTML = '<i class="fa-solid fa-circle-check"></i><span>Successful</span>';
        } else {
            modalStatus.className = 'modal-status failed';
            modalStatus.innerHTML = '<i class="fa-solid fa-circle-xmark"></i><span>Failed</span>';
        }

        try {
            messageFrame.srcdoc = base64ToUtf8(viewButton.dataset.html);
        } catch (error) {
            messageFrame.srcdoc = '<div style="font-family:Arial,sans-serif;padding:40px;text-align:center;color:#b42318;">Mesaj görünüşü açıla bilmədi.</div>';
        }

        openOverlay(viewModalOverlay);
    });

    document.querySelectorAll('.js-close-view').forEach(function (button) {
        button.addEventListener('click', function () {
            closeOverlay(viewModalOverlay);
            messageFrame.srcdoc = '';
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Feedback cavab modalı
    |--------------------------------------------------------------------------
    */
    document.addEventListener('click', function (event) {
        const feedbackButton = event.target.closest('.js-view-feedback');

        if (!feedbackButton) {
            return;
        }

        feedbackModalName.textContent = feedbackButton.dataset.name || '-';
        feedbackModalEmail.textContent = feedbackButton.dataset.email || '-';
        feedbackModalDate.textContent = feedbackButton.dataset.date || '-';

        setAnswer(feedbackAnswer1, feedbackButton.dataset.q1 || '');
        setAnswer(feedbackAnswer2, feedbackButton.dataset.q2 || '');
        setAnswer(feedbackAnswer3, feedbackButton.dataset.q3 || '');
        setAnswer(feedbackAnswer4, feedbackButton.dataset.q4 || '');
        setAnswer(feedbackAnswer5, feedbackButton.dataset.q5 || '');
        setAnswer(feedbackSuggestion, feedbackButton.dataset.suggestion || '');

        openOverlay(feedbackModalOverlay);
    });

    document.querySelectorAll('.js-close-feedback').forEach(function (button) {
        button.addEventListener('click', function () {
            closeOverlay(feedbackModalOverlay);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Silmə modalı
    |--------------------------------------------------------------------------
    */
    document.addEventListener('click', function (event) {
        const deleteButton = event.target.closest('.js-delete-email');

        if (!deleteButton) {
            return;
        }

        deleteId.value = deleteButton.dataset.id || '';
        deletePersonName.textContent = deleteButton.dataset.name || '-';

        openOverlay(deleteModalOverlay);
    });

    document.querySelectorAll('.js-close-delete').forEach(function (button) {
        button.addEventListener('click', function () {
            closeOverlay(deleteModalOverlay);
            deleteId.value = '';
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Mobil paylaşım
    |--------------------------------------------------------------------------
    */
    const questionTexts = [
        {
            en: 'Are the lessons delivered in accordance with the approved syllabus?',
            az: 'Dərslər təsdiqlənmiş sillabusa uyğun keçirilirmi?'
        },
        {
            en: 'Does the trainer explain the topics in a clear and understandable manner?',
            az: 'Təlimçi mövzuları aydın və anlaşıqlı şəkildə izah edirmi?'
        },
        {
            en: 'Have you been provided with comprehensive information regarding the program?',
            az: 'Proqramla bağlı sizə dolğun məlumat verilibmi?'
        },
        {
            en: 'Are the relevant learning materials shared with you at the end of each session?',
            az: 'Hər dərsin sonunda müvafiq tədris materialları sizinlə paylaşılırmı?'
        },
        {
            en: 'How would you evaluate the overall quality of the program and the support provided by the center?',
            az: 'Proqramın ümumi keyfiyyətini və mərkəzin göstərdiyi dəstəyi necə qiymətləndirirsiniz?'
        }
    ];

    const directAnswerTranslations = {
        'yes': 'Bəli',
        'no': 'Xeyr',
        'true': 'Bəli',
        'false': 'Xeyr',
        'excellent': 'Əla',
        'very good': 'Çox yaxşı',
        'good': 'Yaxşı',
        'normal': 'Normal',
        'average': 'Orta',
        'bad': 'Pis',
        'very bad': 'Çox pis',
        'poor': 'Zəif',
        'great': 'Möhtəşəm',
        'perfect': 'Mükəmməl',
        'satisfied': 'Razıyam',
        'not satisfied': 'Razı deyiləm',
        'partially': 'Qismən',
        'sometimes': 'Bəzən',
        'always': 'Həmişə',
        'never': 'Heç vaxt',
        'no answer provided.': 'Cavab qeyd edilməyib.',
        'no answer provided': 'Cavab qeyd edilməyib.',
        'thank you': 'Təşəkkür edirəm',
        'thanks': 'Təşəkkürlər',
        'everything is good': 'Hər şey yaxşıdır',
        'everything is fine': 'Hər şey qaydasındadır',
        'i am satisfied': 'Mən razıyam',
        'i am very satisfied': 'Mən çox razıyam',
        'the trainer explains clearly': 'Təlimçi aydın izah edir',
        'materials are shared': 'Materiallar paylaşılır',
        'materials are not shared': 'Materiallar paylaşılmır'
    };

    function normalizeText(value) {
        return (value || '').toString().replace(/\s+/g, ' ').trim();
    }

    function getLocalAnswerTranslation(value) {
        const cleanValue = normalizeText(value);

        if (cleanValue === '') {
            return 'Cavab qeyd edilməyib.';
        }

        const key = cleanValue.toLowerCase();

        if (directAnswerTranslations[key]) {
            return directAnswerTranslations[key];
        }

        return cleanValue;
    }

    function splitTextForTranslate(text, maxLength) {
        const lines = text.split('\n');
        const chunks = [];
        let currentChunk = '';

        lines.forEach(function (line) {
            const nextLine = currentChunk ? currentChunk + '\n' + line : line;

            if (nextLine.length > maxLength && currentChunk) {
                chunks.push(currentChunk);
                currentChunk = line;
            } else {
                currentChunk = nextLine;
            }
        });

        if (currentChunk) {
            chunks.push(currentChunk);
        }

        return chunks;
    }

    async function translateChunkToAz(text) {
        const cleanText = normalizeText(text);

        if (cleanText === '') {
            return 'Cavab qeyd edilməyib.';
        }

        const localTranslation = getLocalAnswerTranslation(cleanText);

        if (localTranslation !== cleanText) {
            return localTranslation;
        }

        const translateUrl = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=az&dt=t&q=' + encodeURIComponent(text);

        try {
            const response = await fetch(translateUrl, {
                method: 'GET'
            });

            if (!response.ok) {
                throw new Error('Translate request failed');
            }

            const data = await response.json();

            if (!Array.isArray(data) || !Array.isArray(data[0])) {
                throw new Error('Translate response is invalid');
            }

            const translated = data[0]
                .map(function (item) {
                    return Array.isArray(item) ? item[0] : '';
                })
                .join('')
                .trim();

            return translated || cleanText;
        } catch (error) {
            return localTranslation;
        }
    }

    async function translateLongTextToAz(text) {
        const chunks = splitTextForTranslate(text, 1300);
        const translatedChunks = [];

        for (const chunk of chunks) {
            translatedChunks.push(await translateChunkToAz(chunk));
        }

        return translatedChunks.join('\n');
    }

    async function buildShareText(button) {
        const name = normalizeText(button.dataset.name) || '-';
        const email = normalizeText(button.dataset.email) || '-';
        const record = normalizeText(button.dataset.record) || '-';
        const sendDate = normalizeText(button.dataset.sendDate) || '-';
        const feedbackDate = normalizeText(button.dataset.feedbackDate) || '-';
        const status = normalizeText(button.dataset.status) || '-';
        const hasFeedback = button.dataset.hasFeedback === '1';

        const answers = [
            button.dataset.q1 || '',
            button.dataset.q2 || '',
            button.dataset.q3 || '',
            button.dataset.q4 || '',
            button.dataset.q5 || ''
        ];

        const suggestion = normalizeText(button.dataset.suggestion);
        const suggestionText = suggestion || 'No answer provided.';

        let text = '';
        text += '*Feedback məlumatı*\n';
        text += '------------------------------\n';
        text += 'İştirakçı: ' + name + '\n';
        text += 'Email: ' + email + '\n';
        text += 'Record: #' + record + '\n';
        text += 'Göndərilmə tarixi: ' + sendDate + '\n';
        text += 'Status: ' + status + '\n';

        if (!hasFeedback) {
            text += '\nFeedback cavabı: Hələ cavab yazılmayıb.\n';
            return text;
        }

        text += 'Cavab tarixi: ' + feedbackDate + '\n';

        text += '\n*Suallar*\n';
        text += '------------------------------\n';

        questionTexts.forEach(function (question, index) {
            text += (index + 1) + ') ' + question.en + '\n';
        });

        text += '6) Additional questions or suggestions\n';

        text += '\n*Cavablar*\n';
        text += '------------------------------\n';

        questionTexts.forEach(function (question, index) {
            const answer = normalizeText(answers[index]);
            const answerText = answer || 'No answer provided.';
            text += (index + 1) + ') ' + answerText + '\n';
        });

        text += '6) ' + suggestionText + '\n';

        let translationSource = '';
        translationSource += 'Feedback məlumatı\n';
        translationSource += 'İştirakçı: ' + name + '\n';
        translationSource += 'Email: ' + email + '\n';
        translationSource += 'Record: #' + record + '\n';
        translationSource += 'Göndərilmə tarixi: ' + sendDate + '\n';
        translationSource += 'Status: ' + status + '\n';
        translationSource += 'Cavab tarixi: ' + feedbackDate + '\n\n';
        translationSource += 'Suallar\n';

        questionTexts.forEach(function (question, index) {
            translationSource += (index + 1) + ') ' + question.az + '\n';
        });

        translationSource += '6) Əlavə sual və ya təkliflər\n\n';
        translationSource += 'Cavablar\n';

        for (let index = 0; index < answers.length; index++) {
            const answer = normalizeText(answers[index]);
            const answerText = answer || 'No answer provided.';
            const translatedAnswer = await translateChunkToAz(answerText);
            translationSource += (index + 1) + ') ' + translatedAnswer + '\n';
        }

        const translatedSuggestion = await translateChunkToAz(suggestionText);
        translationSource += '6) ' + translatedSuggestion + '\n';

        const fullTranslation = await translateLongTextToAz(translationSource);

        text += '\n*Azərbaycan dilində tərcümə*\n';
        text += '------------------------------\n';
        text += fullTranslation;

        text += '\n\n------------------------------\n';
        text += 'HR ACADEMY / USA International Experts Advancement Center';

        return text;
    }

    async function copyShareText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }

        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.left = '-9999px';
        textarea.style.top = '-9999px';
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
    }

    document.addEventListener('click', async function (event) {
        const shareButton = event.target.closest('.js-share-feedback');

        if (!shareButton) {
            return;
        }

        const originalButtonContent = shareButton.innerHTML;
        shareButton.disabled = true;
        shareButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const shareText = await buildShareText(shareButton);

            if (navigator.share) {
                await navigator.share({
                    title: 'Feedback məlumatı',
                    text: shareText
                });
                return;
            }

            await copyShareText(shareText);

            const openWhatsapp = confirm('Paylaşım mətni kopyalandı. WhatsApp-da açmaq istəyirsiniz?');

            if (openWhatsapp) {
                window.open('https://wa.me/?text=' + encodeURIComponent(shareText), '_blank');
            }
        } catch (error) {
            const fallbackText = 'Feedback məlumatı paylaşım üçün hazırlana bilmədi.';
            const whatsappUrl = 'https://wa.me/?text=' + encodeURIComponent(fallbackText);
            window.open(whatsappUrl, '_blank');
        } finally {
            shareButton.disabled = false;
            shareButton.innerHTML = originalButtonContent;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Arxa fondan modal bağlama
    |--------------------------------------------------------------------------
    */
    viewModalOverlay.addEventListener('click', function (event) {
        if (event.target === viewModalOverlay) {
            closeOverlay(viewModalOverlay);
            messageFrame.srcdoc = '';
        }
    });

    feedbackModalOverlay.addEventListener('click', function (event) {
        if (event.target === feedbackModalOverlay) {
            closeOverlay(feedbackModalOverlay);
        }
    });

    deleteModalOverlay.addEventListener('click', function (event) {
        if (event.target === deleteModalOverlay) {
            closeOverlay(deleteModalOverlay);
            deleteId.value = '';
        }
    });

    /*
    |--------------------------------------------------------------------------
    | ESC ilə bağlama
    |--------------------------------------------------------------------------
    */
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeOverlay(viewModalOverlay);
            closeOverlay(feedbackModalOverlay);
            closeOverlay(deleteModalOverlay);
            messageFrame.srcdoc = '';
            deleteId.value = '';
        }
    });
});
</script>

</body>
</html>