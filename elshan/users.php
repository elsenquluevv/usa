<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config/db.php';

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

$successMessage = "";
$errorMessage = "";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function dbIsPdo() {
    global $pdo;
    return isset($pdo) && $pdo instanceof PDO;
}

function dbIsMysqli() {
    global $conn;
    return isset($conn) && $conn instanceof mysqli;
}

function getStatusHtml($status) {
    $statusLower = strtolower(trim((string)$status));

    if ($statusLower === '1' || $statusLower === 'active' || $statusLower === 'aktiv' || $statusLower === 'enabled') {
        return '<span class="status-pill status-active"><span class="status-dot bg-active"></span> Aktiv</span>';
    }

    if ($statusLower === '0' || $statusLower === 'passive' || $statusLower === 'deactive' || $statusLower === 'deaktiv' || $statusLower === 'disabled') {
        return '<span class="status-pill status-passive"><span class="status-dot bg-passive"></span> Deaktiv</span>';
    }

    return '<span class="status-pill status-pending"><span class="status-dot bg-pending"></span> ' . e($status) . '</span>';
}

function formatDateTime($date) {
    if (!empty($date) && strtotime($date)) {
        return date("d.m.Y H:i", strtotime($date));
    }

    return "-";
}

try {
    if (!dbIsPdo() && !dbIsMysqli()) {
        throw new Exception("DB bağlantısı tapılmadı. config/db.php içində \$pdo və ya \$conn olmalıdır.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'add_user') {
            $userName = trim($_POST['user_name'] ?? '');
            $userEmail = trim($_POST['user_email'] ?? '');
            $userPassword = trim($_POST['user_password'] ?? '');
            $status = trim($_POST['status'] ?? 'active');

            if ($userName === '') {
                throw new Exception("İstifadəçi adı boş ola bilməz.");
            }

            if ($userEmail === '' || !filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Email düzgün deyil.");
            }

            if (strlen($userPassword) < 6) {
                throw new Exception("Şifrə minimum 6 simvol olmalıdır.");
            }

            $passwordHash = password_hash($userPassword, PASSWORD_DEFAULT);

            if (dbIsPdo()) {
                global $pdo;

                $checkStmt = $pdo->prepare("SELECT id FROM users WHERE user_email = ? LIMIT 1");
                $checkStmt->execute([$userEmail]);

                if ($checkStmt->fetch(PDO::FETCH_ASSOC)) {
                    throw new Exception("Bu email artıq mövcuddur.");
                }

                $stmt = $pdo->prepare("
                    INSERT INTO users (user_name, user_email, user_password_hash, status, created_at)
                    VALUES (?, ?, ?, ?, NOW())
                ");
                $stmt->execute([$userName, $userEmail, $passwordHash, $status]);

            } else {
                global $conn;

                $checkStmt = $conn->prepare("SELECT id FROM users WHERE user_email = ? LIMIT 1");
                $checkStmt->bind_param("s", $userEmail);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();

                if ($checkResult && $checkResult->num_rows > 0) {
                    throw new Exception("Bu email artıq mövcuddur.");
                }

                $stmt = $conn->prepare("
                    INSERT INTO users (user_name, user_email, user_password_hash, status, created_at)
                    VALUES (?, ?, ?, ?, NOW())
                ");
                $stmt->bind_param("ssss", $userName, $userEmail, $passwordHash, $status);
                $stmt->execute();
            }

            $successMessage = "İstifadəçi uğurla əlavə edildi.";
        }

        if ($action === 'delete_user') {
            $id = (int)($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("Silinməsi üçün düzgün ID tapılmadı.");
            }

            if (dbIsPdo()) {
                global $pdo;

                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);

            } else {
                global $conn;

                $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
            }

            $successMessage = "İstifadəçi silindi.";
        }

        if ($action === 'change_password') {
            $id = (int)($_POST['id'] ?? 0);
            $newPassword = trim($_POST['new_password'] ?? '');

            if ($id <= 0) {
                throw new Exception("Şifrə dəyişmək üçün düzgün ID tapılmadı.");
            }

            if (strlen($newPassword) < 6) {
                throw new Exception("Yeni şifrə minimum 6 simvol olmalıdır.");
            }

            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

            if (dbIsPdo()) {
                global $pdo;

                $stmt = $pdo->prepare("UPDATE users SET user_password_hash = ? WHERE id = ?");
                $stmt->execute([$newPasswordHash, $id]);

            } else {
                global $conn;

                $stmt = $conn->prepare("UPDATE users SET user_password_hash = ? WHERE id = ?");
                $stmt->bind_param("si", $newPasswordHash, $id);
                $stmt->execute();
            }

            $successMessage = "Şifrə uğurla dəyişdirildi.";
        }
    }
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}

$users = [];

try {
    $sql = "SELECT id, user_name, user_email, user_password_hash, status, created_at 
            FROM users 
            ORDER BY id DESC";

    if (dbIsPdo()) {
        $stmt = $pdo->query($sql);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            throw new Exception("MySQL sorğu xətası: " . mysqli_error($conn));
        }

        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İstifadəçilər | Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: rgba(37, 99, 235, 0.08);
            --success: #22c55e;
            --danger: #ef4444;
            --warning: #f59e0b;
            --bg-body: #f4f7fb;
            --bg-card: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --radius: 20px;
        }

        [data-theme="dark"] {
            --bg-body: #0b0f1a;
            --bg-card: #151b28;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border: #242b3d;
            --primary-soft: rgba(37, 99, 235, 0.16);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            transition: 0.3s ease;
        }

        .content-wrapper {
            background: transparent !important;
        }

        .page-title {
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 0;
        }

        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
            padding: 24px;
            margin-bottom: 2rem;
        }

        .top-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 18px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-modern {
            border: none;
            border-radius: 12px;
            padding: 10px 15px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .btn-primary-modern {
            background: var(--primary);
            color: #fff;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-danger-modern {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .btn-danger-modern:hover {
            background: var(--danger);
            color: #fff;
        }

        .btn-warning-modern {
            background: rgba(245, 158, 11, 0.12);
            color: var(--warning);
        }

        .btn-warning-modern:hover {
            background: var(--warning);
            color: #fff;
        }

        .table {
            color: var(--text-main) !important;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-bottom: 0 !important;
        }

        .table thead th {
            border: none !important;
            background: transparent !important;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            padding: 12px 14px;
            white-space: nowrap;
        }

        .table tbody tr {
            background: var(--bg-card);
            transition: 0.2s ease;
        }

        .table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.07);
        }

        .table td {
            vertical-align: middle !important;
            border-top: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
            padding: 15px 14px;
        }

        .table td:first-child {
            border-left: 1px solid var(--border) !important;
            border-radius: 14px 0 0 14px;
        }

        .table td:last-child {
            border-right: 1px solid var(--border) !important;
            border-radius: 0 14px 14px 0;
        }

        .user-name {
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 3px;
        }

        .user-email {
            font-size: 13px;
            color: var(--text-muted);
            word-break: break-word;
        }

        .hash-box {
            display: inline-block;
            max-width: 260px;
            padding: 7px 10px;
            border-radius: 10px;
            background: var(--primary-soft);
            color: var(--primary);
            font-family: Consolas, Monaco, 'Courier New', monospace;
            font-size: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.11);
            color: var(--success);
        }

        .status-passive {
            background: rgba(239, 68, 68, 0.11);
            color: var(--danger);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.12);
            color: var(--warning);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .bg-active {
            background: var(--success);
        }

        .bg-passive {
            background: var(--danger);
        }

        .bg-pending {
            background: var(--warning);
        }

        .date-text {
            color: var(--text-muted);
            font-size: 13px;
            white-space: nowrap;
        }

        .id-badge {
            font-weight: 800;
            color: var(--text-muted);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-buttons button {
            font-size: 12px;
            padding: 8px 10px;
            border-radius: 10px;
        }

        .empty-box {
            padding: 40px 20px;
            text-align: center;
            color: var(--text-muted);
            border: 1px dashed var(--border);
            border-radius: 16px;
        }

        .modal-content {
            border-radius: 18px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-main);
            overflow: hidden;
        }

        .modal-header {
            border-bottom: 1px solid var(--border);
        }

        .modal-footer {
            border-top: 1px solid var(--border);
        }

        .modal-title {
            font-weight: 800;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 11px 13px;
            background: var(--bg-card);
            color: var(--text-main);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.12);
            background: var(--bg-card);
            color: var(--text-main);
        }

        label {
            font-weight: 700;
            font-size: 13px;
            color: var(--text-main);
        }

        .alert {
            border-radius: 14px;
            border: none;
            font-weight: 600;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 6px 10px;
            background: var(--bg-card);
            color: var(--text-main);
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            color: var(--text-muted) !important;
            font-size: 13px;
        }

        .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
        }

        @media (max-width: 768px) {
            .glass-card {
                padding: 14px;
                border-radius: 16px;
            }

            .content-header .container-fluid,
            .content .container-fluid {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            .page-title {
                font-size: 24px;
            }

            .hash-box {
                max-width: 170px;
            }

            .table td {
                padding: 12px;
            }

            .top-actions {
                justify-content: flex-start;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <?php include "dashboard.php"; ?>

    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid px-md-5">
                <div class="row pt-4 mb-3 align-items-center">
                    <div class="col-sm-8">
                        <h1 class="page-title">
                            <i class="fas fa-users-cog mr-2 text-primary"></i>
                            İstifadəçilər
                        </h1>
                        <p class="page-subtitle">
                            Sistem istifadəçilərinin əlavə edilməsi, silinməsi və şifrə idarəsi
                        </p>
                    </div>

                    <div class="col-sm-4 text-sm-right mt-3 mt-sm-0">
                        <button type="button" class="btn-modern btn-primary-modern" data-toggle="modal" data-target="#addUserModal">
                            <i class="fas fa-plus"></i>
                            Yeni istifadəçi
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid px-md-5">

                <?php if ($successMessage !== '') { ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-1"></i>
                        <?= e($successMessage) ?>
                    </div>
                <?php } ?>

                <?php if ($errorMessage !== '') { ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <?= e($errorMessage) ?>
                    </div>
                <?php } ?>

                <div class="glass-card">

                    <?php if (count($users) > 0) { ?>

                        <table id="usersTable" class="table dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th width="5%">ID</th>
                                    <th width="22%">İstifadəçi</th>
                                    <th width="25%">Şifrə Hash</th>
                                    <th width="13%">Status</th>
                                    <th width="15%">Tarix</th>
                                    <th width="20%">Əməliyyat</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($users as $row) { ?>
                                    <?php
                                        $id = $row['id'] ?? '';
                                        $userName = $row['user_name'] ?? '';
                                        $userEmail = $row['user_email'] ?? '';
                                        $passwordHash = $row['user_password_hash'] ?? '';
                                        $status = $row['status'] ?? '';
                                        $createdAt = $row['created_at'] ?? '';
                                    ?>

                                    <tr>
                                        <td>
                                            <span class="id-badge">#<?= e($id) ?></span>
                                        </td>

                                        <td>
                                            <div class="user-name"><?= e($userName) ?></div>
                                            <div class="user-email"><?= e($userEmail) ?></div>
                                        </td>

                                        <td>
                                            <span class="hash-box" title="<?= e($passwordHash) ?>">
                                                <?= e($passwordHash) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= getStatusHtml($status) ?>
                                        </td>

                                        <td>
                                            <span class="date-text">
                                                <i class="far fa-clock mr-1"></i>
                                                <?= e(formatDateTime($createdAt)) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="action-buttons">

                                                <button 
                                                    type="button"
                                                    class="btn-modern btn-warning-modern"
                                                    data-toggle="modal"
                                                    data-target="#changePasswordModal"
                                                    data-id="<?= e($id) ?>"
                                                    data-name="<?= e($userName) ?>">
                                                    <i class="fas fa-key"></i>
                                                    Şifrə dəyiş
                                                </button>

                                                <form method="POST" style="display:inline;" onsubmit="return confirm('Bu istifadəçini silmək istədiyinizə əminsiniz?');">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <input type="hidden" name="id" value="<?= e($id) ?>">
                                                    <button type="submit" class="btn-modern btn-danger-modern">
                                                        <i class="fas fa-trash"></i>
                                                        Sil
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                    <?php } else { ?>

                        <div class="empty-box">
                            <i class="fas fa-users fa-2x mb-3"></i>
                            <div>Hələ istifadəçi məlumatı yoxdur.</div>
                        </div>

                    <?php } ?>

                </div>
            </div>
        </section>

    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="add_user">

            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">
                    <i class="fas fa-user-plus mr-1 text-primary"></i>
                    Yeni istifadəçi əlavə et
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Bağla">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">
                    <label>Ad / İstifadəçi adı</label>
                    <input type="text" name="user_name" class="form-control" placeholder="Məsələn: Admin" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="user_email" class="form-control" placeholder="example@mail.com" required>
                </div>

                <div class="form-group">
                    <label>Şifrə</label>
                    <input type="password" name="user_password" class="form-control" placeholder="Minimum 6 simvol" minlength="6" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="active">Aktiv</option>
                        <option value="passive">Deaktiv</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modern btn-danger-modern" data-dismiss="modal">
                    Bağla
                </button>
                <button type="submit" class="btn-modern btn-primary-modern">
                    <i class="fas fa-save"></i>
                    Yadda saxla
                </button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="change_password">
            <input type="hidden" name="id" id="change_password_user_id">

            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">
                    <i class="fas fa-key mr-1 text-warning"></i>
                    Şifrəni dəyiş
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Bağla">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="alert alert-warning mb-3">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span id="change_password_user_name"></span> üçün yeni şifrə təyin ediləcək.
                </div>

                <div class="form-group">
                    <label>Yeni şifrə</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Minimum 6 simvol" minlength="6" required>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modern btn-danger-modern" data-dismiss="modal">
                    Bağla
                </button>
                <button type="submit" class="btn-modern btn-warning-modern">
                    <i class="fas fa-save"></i>
                    Şifrəni dəyiş
                </button>
            </div>
        </form>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function () {
    if ($('#usersTable').length) {
        $('#usersTable').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[0, "desc"]],
            pageLength: 10,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/az.json"
            },
            drawCallback: function () {
                $('.pagination').addClass('pagination-sm');
            }
        });
    }

    $('#changePasswordModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var userId = button.data('id');
        var userName = button.data('name');

        $('#change_password_user_id').val(userId);
        $('#change_password_user_name').text(userName);
    });
});

function applyTheme() {
    var theme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', theme);
}

applyTheme();
</script>

</body>
</html>