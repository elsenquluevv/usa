<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "../config/db.php";

/* Məlumatları çəkirik */
$stmt = $pdo->query("SELECT * FROM instructors ORDER BY id DESC");
$instructors = $stmt->fetchAll(PDO::FETCH_ASSOC);

$current_page = basename($_SERVER['PHP_SELF']);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Təlimçilər | Admin Panel</title>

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
            --orange: #f59e0b;
            --red: #ef4444;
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

        .btn-add {
            height: 42px;
            padding: 0 16px;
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
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.22);
            transition: 0.2s ease;
        }

        .btn-add:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            color: #ffffff !important;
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

        .instructor-box {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 220px;
        }

        .profile-img-mini {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 14px;
            object-fit: cover;
            background: rgba(37, 99, 235, 0.08);
            border: 1px solid rgba(37, 99, 235, 0.12);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .profile-img-mini img {
            width: 100%;
            height: 100%;
            border-radius: 14px;
            object-fit: cover;
        }

        .instructor-name {
            font-weight: 800;
            color: var(--text);
            margin-bottom: 3px;
        }

        .instructor-code {
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .specialty-text {
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
        }

        .experience-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.12);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-badge.active {
            background: rgba(22, 163, 74, 0.10);
            color: var(--green);
        }

        .status-badge.inactive {
            background: rgba(245, 158, 11, 0.13);
            color: var(--orange);
        }

        .country-text {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff !important;
            font-size: 13px;
            transition: 0.2s ease;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            color: #ffffff !important;
        }

        .action-btn.edit {
            background: var(--primary);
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

            .instructor-name {
                font-size: 13px;
            }

            .instructor-code {
                font-size: 11.5px;
            }

            .specialty-text {
                font-size: 12.5px;
            }

            .action-buttons {
                justify-content: flex-start;
                margin-top: 6px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php if (file_exists('dashboard.php')) include "dashboard.php"; ?>

<div class="content-wrapper">
    <div class="container-fluid px-md-5 page-wrap">

        <div class="page-header-custom">
            <div class="page-title-box">
                <div class="page-icon">
                    <i class="fas fa-user-tie"></i>
                </div>

                <div>
                    <h1>Təlimçilər</h1>
                    <p>Sistemdəki bütün müəllimlərin siyahısı və idarəetməsi.</p>
                </div>
            </div>

            <a href="instructor_add.php" class="btn-add">
                <i class="fas fa-plus-circle"></i>
                Yeni Təlimçi
            </a>
        </div>

        <div class="clean-card">
            <div class="clean-card-header">
                <div>
                    <h2>Təlimçi siyahısı</h2>
                    <span>Əlavə edilmiş bütün təlimçilər burada göstərilir.</span>
                </div>
            </div>

            <div class="clean-card-body">

                <?php if (empty($instructors)): ?>
                    <div class="empty-box">
                        <i class="fas fa-inbox"></i>
                        Hələ təlimçi əlavə olunmayıb.
                    </div>
                <?php else: ?>

                    <table id="instructorTable" class="table table-hover dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Profil / Ad</th>
                                <th>İxtisas</th>
                                <th>Təcrübə</th>
                                <th>Status</th>
                                <th class="text-center">Ölkə</th>
                                <th class="text-right">Əməliyyat</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($instructors as $row):
                                $imgPath = (!empty($row['profile_image'])) ? '../' . $row['profile_image'] : '';
                            ?>
                                <tr>
                                    <td>
                                        <div class="instructor-box">
                                            <div class="profile-img-mini">
                                                <?php if ($imgPath && file_exists($imgPath)): ?>
                                                    <img src="<?= e($imgPath) ?>" alt="<?= e($row['full_name'] ?? 'Təlimçi') ?>">
                                                <?php else: ?>
                                                    <i class="fas fa-user"></i>
                                                <?php endif; ?>
                                            </div>

                                            <div>
                                                <div class="instructor-name"><?= e($row['full_name'] ?? '-') ?></div>
                                                <div class="instructor-code"><?= e($row['instructor_code'] ?? '-') ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="specialty-text">
                                            <?= e($row['specialty'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="experience-badge">
                                            <i class="fas fa-briefcase"></i>
                                            <?= e($row['experience'] ?? '0') ?> il təcrübə
                                        </span>
                                    </td>

                                    <td>
                                        <?php if (($row['status'] ?? '') === 'active'): ?>
                                            <span class="status-badge active">
                                                <i class="fas fa-circle-check"></i>
                                                Active
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge inactive">
                                                <i class="fas fa-clock"></i>
                                                Inactive
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <span class="country-text">
                                            <?= e($row['country'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td class="text-right">
                                        <div class="action-buttons">
                                            <a href="instructor_edit.php?id=<?= e($row['id'] ?? '') ?>" class="action-btn edit" title="Redaktə et">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a onclick="return confirm('Bu təlimçini silmək istədiyinizdən əminsiniz?')"
                                               href="instructor_delete.php?id=<?= e($row['id'] ?? '') ?>"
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

<?php if (file_exists('footer.php')) include "footer.php"; ?>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    $('#instructorTable').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[0, "asc"]],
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
});
</script>

</body>
</html>