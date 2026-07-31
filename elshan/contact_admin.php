<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "../config/db.php";

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

try {
    $query = "SELECT * FROM contact_messages ORDER BY id DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("SQL Error: " . $e->getMessage());
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function shortText($text, $limit = 55) {
    $text = trim(strip_tags((string)$text));

    if (mb_strlen($text, 'UTF-8') <= $limit) {
        return $text;
    }

    return mb_substr($text, 0, $limit, 'UTF-8') . '...';
}

function formatDateAz($date) {
    if (!$date) {
        return '-';
    }

    $time = strtotime($date);

    if (!$time) {
        return e($date);
    }

    return date("d.m.Y H:i", $time);
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Əlaqə Mesajları | Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap4.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">

    <style>
        :root {
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --border: #e5e7eb;
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --red: #ef4444;
            --info: #0891b2;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg) !important;
            color: var(--text);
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

        .sender-box {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 190px;
        }

        .sender-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 14px;
            background: rgba(37, 99, 235, 0.10);
            border: 1px solid rgba(37, 99, 235, 0.12);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sender-name {
            font-weight: 800;
            color: var(--text);
            margin-bottom: 3px;
        }

        .sender-small {
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .email-text {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .subject-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 240px;
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.12);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .date-text {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .date-text i {
            color: var(--primary);
            margin-right: 5px;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
        }

        .action-btn {
            height: 34px;
            min-width: 34px;
            padding: 0 11px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 700;
            transition: 0.2s ease;
            cursor: pointer;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            color: #ffffff !important;
        }

        .action-btn.view {
            background: var(--info);
        }

        .action-btn.delete {
            background: var(--red);
        }

        .empty-box {
            border: 1px dashed var(--border);
            background: #f8fafc;
            border-radius: 16px;
            padding: 34px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .empty-box i {
            display: block;
            font-size: 32px;
            margin-bottom: 10px;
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

        .modal-content {
            border: none;
            border-radius: 18px !important;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        .modal-header {
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 18px 20px;
        }

        .modal-title {
            color: var(--text);
            font-weight: 800;
            font-size: 18px;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            margin-bottom: 6px;
        }

        .modal-subject {
            margin: 0;
            color: var(--text);
            font-weight: 700;
            font-size: 14px;
        }

        .modal-message {
            margin-top: 8px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px;
            color: var(--text);
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-wrap;
            max-height: 360px;
            overflow-y: auto;
        }

        .btn-close-modal {
            height: 38px;
            padding: 0 16px;
            border-radius: 11px;
            border: none;
            background: #e5e7eb;
            color: #111827;
            font-size: 13px;
            font-weight: 700;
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

            .sender-name {
                font-size: 13px;
            }

            .sender-small {
                font-size: 11.5px;
            }

            .subject-badge {
                max-width: 180px;
            }

            .action-buttons {
                justify-content: flex-start;
                margin-top: 6px;
            }

            .action-btn span {
                display: none;
            }

            .modal-dialog {
                margin: 12px;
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
                        <i class="fas fa-envelope-open-text"></i>
                    </div>

                    <div>
                        <h1>Əlaqə Mesajları</h1>
                        <p>İstifadəçilərdən gələn bütün sorğuların idarəedilməsi.</p>
                    </div>
                </div>
            </div>

            <div class="clean-card">
                <div class="clean-card-header">
                    <div>
                        <h2>Mesaj siyahısı</h2>
                        <span>Əlaqə formasından göndərilən bütün müraciətlər burada göstərilir.</span>
                    </div>
                </div>

                <div class="clean-card-body">

                    <?php if (empty($result)): ?>
                        <div class="empty-box">
                            <i class="fas fa-inbox"></i>
                            Hələ mesaj daxil olmayıb.
                        </div>
                    <?php else: ?>

                        <table id="contactTable" class="table table-hover dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Göndərən</th>
                                    <th>Email</th>
                                    <th>Mövzu</th>
                                    <th>Tarix</th>
                                    <th class="text-right">Əməliyyat</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($result as $row): ?>
                                    <tr>
                                        <td>
                                            <div class="sender-box">
                                                <div class="sender-avatar">
                                                    <i class="fas fa-user"></i>
                                                </div>

                                                <div>
                                                    <div class="sender-name">
                                                        <?= e($row['fullname'] ?? '-') ?>
                                                    </div>

                                                    <div class="sender-small">
                                                        ID: #<?= e($row['id'] ?? '-') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="email-text">
                                                <?= e($row['email'] ?? '-') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="subject-badge" title="<?= e($row['subject'] ?? '-') ?>">
                                                <i class="fas fa-comment-dots"></i>
                                                <?= e(shortText($row['subject'] ?? '-', 45)) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="date-text">
                                                <i class="far fa-calendar-alt"></i>
                                                <?= e(formatDateAz($row['created_at'] ?? null)) ?>
                                            </span>
                                        </td>

                                        <td class="text-right">
                                            <div class="action-buttons">
                                                <button type="button"
                                                        class="action-btn view btn-open-message"
                                                        data-name="<?= e($row['fullname'] ?? '-') ?>"
                                                        data-email="<?= e($row['email'] ?? '-') ?>"
                                                        data-subject="<?= e($row['subject'] ?? '-') ?>"
                                                        data-message="<?= e($row['message'] ?? '-') ?>">
                                                    <i class="fas fa-eye"></i>
                                                    <span>Bax</span>
                                                </button>

                                                <a onclick="return confirm('Bu mesajı silmək istəyirsiniz?')"
                                                   href="message_delete.php?id=<?= e($row['id'] ?? '') ?>"
                                                   class="action-btn delete"
                                                   title="Sil">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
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

    <div class="modal fade" id="msgModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="mName">Mesaj</h5>
                        <small class="text-muted" id="mEmail"></small>
                    </div>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Bağla">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <span class="modal-label">Mövzu</span>
                        <p id="mSubject" class="modal-subject"></p>
                    </div>

                    <div>
                        <span class="modal-label">Mesaj</span>
                        <div id="mText" class="modal-message"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-close-modal" data-dismiss="modal">Bağla</button>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    $('#contactTable').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[3, "desc"]],
        pageLength: 10,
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

    $(document).on('click', '.btn-open-message', function() {
        const name = $(this).data('name') || '-';
        const email = $(this).data('email') || '-';
        const subject = $(this).data('subject') || '-';
        const message = $(this).data('message') || '-';

        $('#mName').text(name);
        $('#mEmail').text(email);
        $('#mSubject').text(subject);

        const safeMessage = $('<div>').text(message).html().replace(/\n/g, '<br>');
        $('#mText').html(safeMessage);

        $('#msgModal').modal('show');
    });
});
</script>

</body>
</html>