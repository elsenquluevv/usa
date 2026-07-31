<?php
session_start();

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Database connection
|--------------------------------------------------------------------------
*/

$lastMessages = [];
$messagesError = '';
$adminName = 'Administrator';

$connectionFiles = [
    __DIR__ . '/config/db.php',
    __DIR__ . '/database.php',
    __DIR__ . '/config.php',
    __DIR__ . '/connection.php',
    __DIR__ . '/includes/db.php',
    __DIR__ . '/includes/database.php',
    __DIR__ . '/includes/config.php',
];

foreach ($connectionFiles as $file) {
    if (file_exists($file)) {
        include_once $file;
        break;
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function shortText($text, $limit = 95) {
    $text = trim(strip_tags((string)$text));

    if (mb_strlen($text, 'UTF-8') <= $limit) {
        return $text;
    }

    return mb_substr($text, 0, $limit, 'UTF-8') . '...';
}

function formatDateEn($date) {
    if (!$date) {
        return '-';
    }

    $timestamp = strtotime($date);

    if (!$timestamp) {
        return e($date);
    }

    return date('M d, Y H:i', $timestamp);
}

/*
|--------------------------------------------------------------------------
| Logged-in admin name from users.user_name
|--------------------------------------------------------------------------
*/

try {
    $sessionUserId = $_SESSION['user_id'] ?? $_SESSION['id'] ?? $_SESSION['admin_id'] ?? null;
    $sessionUserEmail = $_SESSION['user_email'] ?? $_SESSION['email'] ?? $_SESSION['admin_email'] ?? null;

    if (isset($pdo) && $pdo instanceof PDO) {
        if (!empty($sessionUserId)) {
            $stmt = $pdo->prepare("SELECT user_name FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$sessionUserId]);
            $adminRow = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($adminRow && !empty($adminRow['user_name'])) {
                $adminName = $adminRow['user_name'];
            }
        } elseif (!empty($sessionUserEmail)) {
            $stmt = $pdo->prepare("SELECT user_name FROM users WHERE user_email = ? LIMIT 1");
            $stmt->execute([$sessionUserEmail]);
            $adminRow = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($adminRow && !empty($adminRow['user_name'])) {
                $adminName = $adminRow['user_name'];
            }
        }
    } elseif (isset($conn) && $conn instanceof mysqli) {
        $conn->set_charset("utf8mb4");

        if (!empty($sessionUserId)) {
            $stmt = $conn->prepare("SELECT user_name FROM users WHERE id = ? LIMIT 1");
            $stmt->bind_param("i", $sessionUserId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $adminRow = $result->fetch_assoc();
                if (!empty($adminRow['user_name'])) {
                    $adminName = $adminRow['user_name'];
                }
            }
        } elseif (!empty($sessionUserEmail)) {
            $stmt = $conn->prepare("SELECT user_name FROM users WHERE user_email = ? LIMIT 1");
            $stmt->bind_param("s", $sessionUserEmail);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $adminRow = $result->fetch_assoc();
                if (!empty($adminRow['user_name'])) {
                    $adminName = $adminRow['user_name'];
                }
            }
        }
    } elseif (isset($con) && $con instanceof mysqli) {
        $con->set_charset("utf8mb4");

        if (!empty($sessionUserId)) {
            $stmt = $con->prepare("SELECT user_name FROM users WHERE id = ? LIMIT 1");
            $stmt->bind_param("i", $sessionUserId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $adminRow = $result->fetch_assoc();
                if (!empty($adminRow['user_name'])) {
                    $adminName = $adminRow['user_name'];
                }
            }
        } elseif (!empty($sessionUserEmail)) {
            $stmt = $con->prepare("SELECT user_name FROM users WHERE user_email = ? LIMIT 1");
            $stmt->bind_param("s", $sessionUserEmail);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $adminRow = $result->fetch_assoc();
                if (!empty($adminRow['user_name'])) {
                    $adminName = $adminRow['user_name'];
                }
            }
        }
    } elseif (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->set_charset("utf8mb4");

        if (!empty($sessionUserId)) {
            $stmt = $mysqli->prepare("SELECT user_name FROM users WHERE id = ? LIMIT 1");
            $stmt->bind_param("i", $sessionUserId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $adminRow = $result->fetch_assoc();
                if (!empty($adminRow['user_name'])) {
                    $adminName = $adminRow['user_name'];
                }
            }
        } elseif (!empty($sessionUserEmail)) {
            $stmt = $mysqli->prepare("SELECT user_name FROM users WHERE user_email = ? LIMIT 1");
            $stmt->bind_param("s", $sessionUserEmail);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $adminRow = $result->fetch_assoc();
                if (!empty($adminRow['user_name'])) {
                    $adminName = $adminRow['user_name'];
                }
            }
        }
    }
} catch (Throwable $e) {
    $adminName = 'Administrator';
}

/*
|--------------------------------------------------------------------------
| Latest 10 messages
|--------------------------------------------------------------------------
*/

try {
    $sql = "SELECT id, fullname, email, subject, message, created_at 
            FROM contact_messages 
            ORDER BY created_at DESC, id DESC 
            LIMIT 10";

    if (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->query($sql);
        $lastMessages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif (isset($conn) && $conn instanceof mysqli) {
        $conn->set_charset("utf8mb4");
        $result = $conn->query($sql);

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $lastMessages[] = $row;
            }
        } else {
            $messagesError = "Messages could not be loaded: " . $conn->error;
        }
    } elseif (isset($con) && $con instanceof mysqli) {
        $con->set_charset("utf8mb4");
        $result = $con->query($sql);

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $lastMessages[] = $row;
            }
        } else {
            $messagesError = "Messages could not be loaded: " . $con->error;
        }
    } elseif (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->set_charset("utf8mb4");
        $result = $mysqli->query($sql);

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $lastMessages[] = $row;
            }
        } else {
            $messagesError = "Messages could not be loaded: " . $mysqli->error;
        }
    } else {
        $messagesError = "Database connection was not found. Please check your db.php / config.php file.";
    }
} catch (Throwable $e) {
    $messagesError = "An error occurred while loading messages.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System | Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --page-bg: #f4f7fb;
            --card-bg: #ffffff;
            --soft-card: rgba(255, 255, 255, 0.88);
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;

            --blue: #2563eb;
            --blue-dark: #1e40af;
            --purple: #7c3aed;
            --green: #16a34a;
            --orange: #f97316;
            --red: #ef4444;
            --cyan: #0891b2;

            --shadow-sm: 0 4px 14px rgba(15, 23, 42, 0.06);
            --shadow-md: 0 14px 34px rgba(15, 23, 42, 0.10);
            --shadow-mobile: 0 18px 45px rgba(15, 23, 42, 0.12);
            --radius: 22px;
        }

        html[data-usa-theme="dark"] {
            --page-bg: #0f172a;
            --card-bg: #111827;
            --soft-card: rgba(17, 24, 39, 0.88);
            --text-main: #f9fafb;
            --text-muted: #9ca3af;
            --border: rgba(255,255,255,0.09);
            --shadow-sm: 0 4px 14px rgba(0, 0, 0, 0.25);
            --shadow-md: 0 16px 40px rgba(0, 0, 0, 0.35);
            --shadow-mobile: 0 20px 48px rgba(0, 0, 0, 0.36);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--page-bg) !important;
            color: var(--text-main);
            overflow-x: hidden;
        }

        .content-wrapper {
            background: var(--page-bg) !important;
            padding-top: 8px !important;
        }

        .dashboard-page {
            width: 100%;
            padding: 0 0 28px;
        }

        .dashboard-top {
            display: grid;
            grid-template-columns: 1.6fr 0.8fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .hero-card {
            position: relative;
            overflow: hidden;
            min-height: 220px;
            background:
                radial-gradient(circle at 88% 16%, rgba(255,255,255,0.22), transparent 18%),
                radial-gradient(circle at 72% 95%, rgba(255,255,255,0.12), transparent 18%),
                linear-gradient(135deg, #1e3a8a 0%, #2563eb 48%, #7c3aed 100%);
            border-radius: 28px;
            box-shadow: var(--shadow-md);
            padding: 28px;
            color: #ffffff;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            width: 270px;
            height: 270px;
            right: -90px;
            top: -110px;
            border-radius: 50%;
            background: rgba(255,255,255,0.13);
        }

        .hero-card::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: 105px;
            bottom: -115px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 164px;
        }

        .hero-badge {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 999px;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.22);
            font-size: 12px;
            font-weight: 800;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .hero-title h1 {
            margin: 18px 0 7px;
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -0.9px;
            line-height: 1.12;
        }

        .hero-title p {
            margin: 0;
            max-width: 580px;
            color: rgba(255,255,255,0.84);
            font-size: 14px;
            font-weight: 500;
            line-height: 1.55;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 21px;
            flex-wrap: wrap;
        }

        .hero-btn {
            height: 43px;
            padding: 0 16px;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none !important;
            transition: 0.2s ease;
            white-space: nowrap;
        }

        .hero-btn.primary {
            background: #ffffff;
            color: #1e3a8a;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .hero-btn.secondary {
            background: rgba(255,255,255,0.12);
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.20);
        }

        .hero-btn:hover {
            transform: translateY(-2px);
        }

        .system-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 28px;
            box-shadow: var(--shadow-sm);
            padding: 23px;
            min-height: 220px;
        }

        .system-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .system-card-header h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: var(--text-main);
        }

        .system-icon {
            width: 44px;
            height: 44px;
            border-radius: 16px;
            background: rgba(37, 99, 235, 0.10);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .system-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .system-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .system-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .system-row span {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .system-row b {
            color: var(--text-main);
            font-size: 13px;
            font-weight: 800;
            text-align: right;
        }

        .status-online {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--green) !important;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: var(--green);
            border-radius: 50%;
            box-shadow: 0 0 0 5px rgba(22, 163, 74, 0.12);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: var(--shadow-sm);
            padding: 18px;
            min-height: 132px;
            transition: 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            right: -28px;
            bottom: -28px;
            width: 92px;
            height: 92px;
            border-radius: 50%;
            opacity: 0.11;
        }

        .stat-card.blue::after { background: var(--blue); }
        .stat-card.green::after { background: var(--green); }
        .stat-card.purple::after { background: var(--purple); }
        .stat-card.orange::after { background: var(--orange); }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-card.blue .stat-icon {
            background: rgba(37, 99, 235, 0.10);
            color: var(--blue);
        }

        .stat-card.green .stat-icon {
            background: rgba(22, 163, 74, 0.10);
            color: var(--green);
        }

        .stat-card.purple .stat-icon {
            background: rgba(124, 58, 237, 0.10);
            color: var(--purple);
        }

        .stat-card.orange .stat-icon {
            background: rgba(249, 115, 22, 0.10);
            color: var(--orange);
        }

        .stat-change {
            font-size: 11px;
            font-weight: 800;
            padding: 5px 9px;
            border-radius: 999px;
            background: rgba(22, 163, 74, 0.10);
            color: var(--green);
        }

        .stat-info small {
            display: block;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .stat-info b {
            display: block;
            color: var(--text-main);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.6px;
            line-height: 1.2;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.75fr;
            gap: 18px;
        }

        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 28px;
            box-shadow: var(--shadow-sm);
            padding: 23px;
        }

        .panel-header,
        .messages-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .panel-header h2,
        .messages-header h2 {
            margin: 0;
            color: var(--text-main);
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .panel-header span,
        .messages-header span {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .quick-card {
            position: relative;
            min-height: 136px;
            border-radius: 22px;
            border: 1px solid var(--border);
            background: var(--page-bg);
            padding: 17px;
            text-decoration: none !important;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: 0.2s ease;
            overflow: hidden;
        }

        html[data-usa-theme="dark"] .quick-card {
            background: #0b1220;
        }

        .quick-card:hover {
            transform: translateY(-3px);
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: var(--shadow-sm);
        }

        .quick-card::after {
            content: "";
            position: absolute;
            right: -38px;
            top: -38px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.08);
        }

        .quick-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .quick-icon {
            width: 48px;
            height: 48px;
            border-radius: 18px;
            background: #ffffff;
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
        }

        html[data-usa-theme="dark"] .quick-icon {
            background: #111827;
        }

        .quick-arrow {
            width: 33px;
            height: 33px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            background: rgba(255,255,255,0.60);
            border: 1px solid var(--border);
            transition: 0.2s ease;
        }

        html[data-usa-theme="dark"] .quick-arrow {
            background: #111827;
        }

        .quick-card:hover .quick-arrow {
            color: var(--blue);
            transform: translateX(3px);
        }

        .quick-title {
            position: relative;
            z-index: 2;
        }

        .quick-title b {
            display: block;
            color: var(--text-main);
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .quick-title small {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            line-height: 1.35;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .activity-item {
            display: flex;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .activity-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .activity-dot {
            width: 39px;
            height: 39px;
            min-width: 39px;
            border-radius: 15px;
            background: rgba(37, 99, 235, 0.10);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .activity-text b {
            display: block;
            color: var(--text-main);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .activity-text span {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            line-height: 1.45;
        }

        .messages-panel {
            margin-top: 18px;
        }

        .messages-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .messages-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .messages-table thead th {
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            padding: 0 14px 4px;
            white-space: nowrap;
        }

        .messages-table tbody tr {
            background: var(--page-bg);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        }

        html[data-usa-theme="dark"] .messages-table tbody tr {
            background: #0b1220;
        }

        .messages-table tbody td {
            padding: 14px;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            font-size: 13px;
            vertical-align: middle;
        }

        .messages-table tbody td:first-child {
            border-left: 1px solid var(--border);
            border-top-left-radius: 18px;
            border-bottom-left-radius: 18px;
        }

        .messages-table tbody td:last-child {
            border-right: 1px solid var(--border);
            border-top-right-radius: 18px;
            border-bottom-right-radius: 18px;
        }

        .message-user {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 180px;
        }

        .message-avatar {
            width: 39px;
            height: 39px;
            min-width: 39px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .message-user b {
            display: block;
            color: var(--text-main);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .message-user small {
            display: block;
            color: var(--text-muted);
            font-size: 11.5px;
            font-weight: 600;
        }

        .message-subject {
            font-weight: 800;
            color: var(--text-main);
            min-width: 150px;
        }

        .message-text {
            color: var(--text-muted);
            font-weight: 600;
            min-width: 220px;
            max-width: 420px;
            line-height: 1.45;
        }

        .message-date {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty-messages {
            background: var(--page-bg);
            border: 1px dashed var(--border);
            border-radius: 22px;
            padding: 28px;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 700;
        }

        html[data-usa-theme="dark"] .empty-messages {
            background: #0b1220;
        }

        #loader {
            position: fixed;
            inset: 0;
            background: var(--page-bg);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loader-icon {
            width: 58px;
            height: 58px;
            border-radius: 20px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            font-size: 23px;
        }

        @media (max-width: 1199.98px) {
            .dashboard-top,
            .main-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 991.98px) {
            body {
                background:
                    radial-gradient(circle at top left, rgba(37, 99, 235, 0.16), transparent 35%),
                    radial-gradient(circle at top right, rgba(124, 58, 237, 0.16), transparent 31%),
                    linear-gradient(180deg, #eef4ff 0%, #f8fafc 42%, #f4f7fb 100%) !important;
            }

            html[data-usa-theme="dark"] body {
                background:
                    radial-gradient(circle at top left, rgba(37, 99, 235, 0.20), transparent 35%),
                    radial-gradient(circle at top right, rgba(124, 58, 237, 0.20), transparent 32%),
                    linear-gradient(180deg, #0f172a 0%, #111827 50%, #0b1120 100%) !important;
            }

            .content-wrapper {
                padding-top: 8px !important;
                padding-bottom: 120px !important;
            }

            .dashboard-page {
                padding: 0 10px 0;
            }

            .dashboard-top {
                gap: 14px;
                margin-bottom: 14px;
            }

            .hero-card {
                min-height: 188px;
                padding: 22px;
                border-radius: 32px;
                background:
                    radial-gradient(circle at 88% 18%, rgba(255,255,255,0.24), transparent 20%),
                    radial-gradient(circle at 18% 92%, rgba(255,255,255,0.11), transparent 18%),
                    linear-gradient(135deg, #0f172a 0%, #1d4ed8 52%, #7c3aed 100%);
                box-shadow: 0 24px 56px rgba(30, 64, 175, 0.34);
            }

            .hero-card::before {
                width: 210px;
                height: 210px;
                right: -95px;
                top: -90px;
            }

            .hero-card::after {
                width: 150px;
                height: 150px;
                right: 34px;
                bottom: -86px;
            }

            .hero-content {
                min-height: 142px;
            }

            .hero-badge {
                padding: 7px 11px;
                font-size: 11px;
            }

            .hero-title h1 {
                font-size: 23px;
                line-height: 1.18;
                margin-top: 15px;
                letter-spacing: -0.55px;
            }

            .hero-title p {
                font-size: 13px;
                line-height: 1.55;
                max-width: 100%;
            }

            .hero-actions {
                margin-top: 17px;
                gap: 8px;
            }

            .hero-btn {
                height: 40px;
                border-radius: 16px;
                padding: 0 13px;
                font-size: 12px;
            }

            .system-card,
            .panel-card {
                border-radius: 32px;
                padding: 19px;
                background: var(--soft-card);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                box-shadow: var(--shadow-mobile);
            }

            .system-card {
                min-height: auto;
            }

            .system-card-header h3,
            .panel-header h2,
            .messages-header h2 {
                font-size: 17px;
            }

            .system-row {
                background: rgba(248, 250, 252, 0.72);
                border: 1px solid var(--border);
                border-radius: 18px;
                padding: 12px;
            }

            html[data-usa-theme="dark"] .system-row {
                background: rgba(15, 23, 42, 0.72);
            }

            .system-row:last-child {
                border-bottom: 1px solid var(--border);
            }

            .stats-grid {
                display: flex;
                overflow-x: auto;
                gap: 12px;
                padding: 3px 2px 10px;
                margin: 0 -2px 14px;
                scroll-snap-type: x mandatory;
            }

            .stats-grid::-webkit-scrollbar {
                display: none;
            }

            .stat-card {
                min-width: 172px;
                min-height: 122px;
                border-radius: 28px;
                padding: 16px;
                scroll-snap-align: start;
                background: var(--soft-card);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                box-shadow: 0 16px 36px rgba(15, 23, 42, 0.10);
            }

            .stat-icon {
                width: 43px;
                height: 43px;
                border-radius: 17px;
            }

            .stat-info b {
                font-size: 18px;
            }

            .quick-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .quick-card {
                min-height: 130px;
                border-radius: 28px;
                padding: 16px;
                background: rgba(248, 250, 252, 0.86);
                box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
            }

            html[data-usa-theme="dark"] .quick-card {
                background: rgba(15, 23, 42, 0.86);
            }

            .quick-card::after {
                width: 86px;
                height: 86px;
                right: -36px;
                top: -36px;
            }

            .quick-icon {
                width: 45px;
                height: 45px;
                border-radius: 18px;
            }

            .quick-arrow {
                display: none;
            }

            .quick-title b {
                font-size: 14px;
            }

            .quick-title small {
                font-size: 11.5px;
            }

            .activity-list {
                gap: 11px;
            }

            .activity-item {
                background: rgba(248, 250, 252, 0.86);
                border: 1px solid var(--border);
                border-radius: 23px;
                padding: 13px;
                align-items: center;
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
            }

            html[data-usa-theme="dark"] .activity-item {
                background: rgba(15, 23, 42, 0.86);
            }

            .activity-item:last-child {
                border-bottom: 1px solid var(--border);
            }

            .messages-panel {
                border-radius: 32px;
            }

            .messages-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 9px;
                margin-bottom: 15px;
            }

            .messages-header .hero-btn {
                width: 100%;
            }

            .messages-table-wrap {
                overflow: visible;
            }

            .messages-table,
            .messages-table thead,
            .messages-table tbody,
            .messages-table tr,
            .messages-table td {
                display: block;
                width: 100%;
            }

            .messages-table thead {
                display: none;
            }

            .messages-table {
                border-spacing: 0;
            }

            .messages-table tbody tr {
                position: relative;
                display: block;
                margin-bottom: 13px;
                border: 1px solid var(--border);
                border-radius: 28px;
                background: rgba(248, 250, 252, 0.88);
                overflow: hidden;
                box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
            }

            html[data-usa-theme="dark"] .messages-table tbody tr {
                background: rgba(15, 23, 42, 0.88);
            }

            .messages-table tbody td {
                border: 0 !important;
                padding: 0;
            }

            .message-user {
                padding: 15px 15px 11px;
                min-width: 0;
            }

            .message-avatar {
                width: 42px;
                height: 42px;
                min-width: 42px;
                border-radius: 17px;
                box-shadow: 0 10px 22px rgba(37, 99, 235, 0.18);
            }

            .message-user b {
                font-size: 14px;
            }

            .message-user small {
                font-size: 11.5px;
                word-break: break-word;
            }

            .message-subject {
                padding: 0 15px 8px;
                min-width: 0;
                font-size: 14px;
            }

            .message-subject::before {
                content: "Subject";
                display: block;
                color: var(--text-muted);
                font-size: 10px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                margin-bottom: 4px;
            }

            .message-text {
                padding: 0 15px 13px;
                min-width: 0;
                max-width: 100%;
                font-size: 12.5px;
                line-height: 1.55;
            }

            .message-text::before {
                content: "Message";
                display: block;
                color: var(--text-muted);
                font-size: 10px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                margin-bottom: 4px;
            }

            .message-date {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 12px 15px;
                background: rgba(37, 99, 235, 0.08);
                font-size: 11.5px;
            }

            .message-date::before {
                content: "Date";
                color: var(--text-muted);
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                font-size: 10px;
            }

            .empty-messages {
                border-radius: 26px;
            }
        }

        @media (max-width: 575.98px) {
            .dashboard-page {
                padding-left: 8px;
                padding-right: 8px;
            }

            .hero-card {
                min-height: 182px;
                padding: 20px;
                border-radius: 31px;
            }

            .hero-title h1 {
                font-size: 21px;
            }

            .hero-title p {
                font-size: 12.5px;
            }

            .quick-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .quick-card {
                min-height: 122px;
                padding: 14px;
                border-radius: 25px;
            }

            .quick-icon {
                width: 41px;
                height: 41px;
                border-radius: 16px;
            }

            .quick-title b {
                font-size: 13px;
            }

            .quick-title small {
                font-size: 10.5px;
            }

            .stat-card {
                min-width: 160px;
                min-height: 112px;
                border-radius: 26px;
            }

            .panel-card,
            .system-card {
                border-radius: 30px;
                padding: 17px;
            }

            .panel-header,
            .messages-header {
                margin-bottom: 13px;
            }
        }

        @media (max-width: 410px) {
            .hero-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
                width: 100%;
            }

            .hero-btn {
                width: 100%;
                padding: 0 10px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
            }

            .quick-card {
                min-height: 105px;
            }

            .stat-card {
                min-width: 150px;
            }
        }

        @media (max-width: 340px) {
            .hero-actions {
                grid-template-columns: 1fr;
            }

            .hero-title h1 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">

<div id="loader">
    <div class="loader-icon">
        <i class="fas fa-circle-notch fa-spin"></i>
    </div>
</div>

<div class="wrapper">
    <?php include "dashboard.php"; ?>

    <div class="content-wrapper">
        <div class="container-fluid dashboard-page">

            <div class="dashboard-top">
                <div class="hero-card">
                    <div class="hero-content">
                        <div>
                            <div class="hero-badge">
                                <i class="fas fa-shield-halved"></i>
                                Official Management System
                            </div>

                            <div class="hero-title">
                                <h1>Welcome back, <?= e($adminName) ?></h1>
                                <p>Manage blogs, instructors, certificates, messages, and system records from one professional dashboard.</p>
                            </div>
                        </div>

                        <div class="hero-actions">
                            <a href="certificates.php" class="hero-btn primary">
                                <i class="fas fa-certificate"></i>
                                Certificates
                            </a>

                            <a href="instructors.php" class="hero-btn secondary">
                                <i class="fas fa-user-tie"></i>
                                Instructors
                            </a>
                        </div>
                    </div>
                </div>

                <div class="system-card">
                    <div class="system-card-header">
                        <h3>System Status</h3>
                        <div class="system-icon">
                            <i class="fas fa-server"></i>
                        </div>
                    </div>

                    <div class="system-list">
                        <div class="system-row">
                            <span>Server</span>
                            <b class="status-online">
                                <i class="status-dot"></i>
                                Online
                            </b>
                        </div>

                        <div class="system-row">
                            <span>Security</span>
                            <b>SSL Enabled</b>
                        </div>

                        <div class="system-row">
                            <span>Access Level</span>
                            <b>Administrator</b>
                        </div>

                        <div class="system-row">
                            <span>Last Update</span>
                            <b>Today</b>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <span class="stat-change">Active</span>
                    </div>

                    <div class="stat-info">
                        <small>Certificates</small>
                        <b>International Records</b>
                    </div>
                </div>

                <div class="stat-card green">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <span class="stat-change">Online</span>
                    </div>

                    <div class="stat-info">
                        <small>Instructors</small>
                        <b>Management</b>
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <span class="stat-change">New</span>
                    </div>

                    <div class="stat-info">
                        <small>Blogs</small>
                        <b>Articles</b>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="stat-change">Active</span>
                    </div>

                    <div class="stat-info">
                        <small>Email send</small>
                        <b>Email send list</b>
                    </div>
                </div>
            </div>

            <div class="main-grid">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2>Quick Actions</h2>
                            <span>Most used management sections</span>
                        </div>
                    </div>

                    <div class="quick-grid">
                        <a href="blog.php" class="quick-card">
                            <div class="quick-top">
                                <div class="quick-icon">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                                <div class="quick-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>

                            <div class="quick-title">
                                <b>Blog Posts</b>
                                <small>Manage news and articles</small>
                            </div>
                        </a>

                        <a href="instructors.php" class="quick-card">
                            <div class="quick-top">
                                <div class="quick-icon">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div class="quick-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>

                            <div class="quick-title">
                                <b>Instructors</b>
                                <small>Manage instructor profiles</small>
                            </div>
                        </a>

                        <a href="certificates.php" class="quick-card">
                            <div class="quick-top">
                                <div class="quick-icon">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <div class="quick-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>

                            <div class="quick-title">
                                <b>Certificates</b>
                                <small>Manage certificate registry</small>
                            </div>
                        </a>

                        <a href="email-send.php" class="quick-card">
                            <div class="quick-top">
                                <div class="quick-icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <div class="quick-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>

                            <div class="quick-title">
                                <b>Email</b>
                                <small>Manage system email</small>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h2>Recent Activity</h2>
                            <span>Short system summary</span>
                        </div>
                    </div>

                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-dot">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="activity-text">
                                <b>System is active</b>
                                <span>The admin panel is working normally.</span>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-dot">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="activity-text">
                                <b>Security is enabled</b>
                                <span>SSL protection is currently active.</span>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-dot">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="activity-text">
                                <b>Database is ready</b>
                                <span>Management modules are available.</span>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="activity-dot">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div class="activity-text">
                                <b>Login verified</b>
                                <span>Administrator session is currently active.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-card messages-panel">
                <div class="messages-header">
                    <div>
                        <h2>Latest 10 Messages</h2>
                        <span>Recent requests submitted from the contact form</span>
                    </div>

                    <a href="contact_admin.php" class="hero-btn primary" style="height: 38px;">
                        <i class="fas fa-envelope-open-text"></i>
                        View All
                    </a>
                </div>

                <?php if (!empty($messagesError)): ?>
                    <div class="empty-messages">
                        <i class="fas fa-circle-exclamation"></i>
                        <?= e($messagesError) ?>
                    </div>
                <?php elseif (empty($lastMessages)): ?>
                    <div class="empty-messages">
                        <i class="fas fa-inbox"></i>
                        No messages yet.
                    </div>
                <?php else: ?>
                    <div class="messages-table-wrap">
                        <table class="messages-table">
                            <thead>
                                <tr>
                                    <th>Sender</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($lastMessages as $msg): ?>
                                    <tr>
                                        <td>
                                            <div class="message-user">
                                                <div class="message-avatar">
                                                    <i class="fas fa-user"></i>
                                                </div>

                                                <div>
                                                    <b><?= e($msg['fullname'] ?? 'Unknown') ?></b>
                                                    <small><?= e($msg['email'] ?? '-') ?></small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="message-subject">
                                                <?= e(shortText($msg['subject'] ?? '-', 45)) ?>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="message-text">
                                                <?= e(shortText($msg['message'] ?? '-', 110)) ?>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="message-date">
                                                <?= e(formatDateEn($msg['created_at'] ?? null)) ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
    $(window).on('load', function () {
        $('#loader').fadeOut('fast');
    });
</script>

</body>
</html>