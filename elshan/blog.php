<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "config/db.php";

/* Silmə əməliyyatı */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: blog.php?deleted=1");
    exit;
}

/* Blog yazılarını götür */
$stmt = $pdo->prepare("SELECT * FROM blog_posts ORDER BY publish_date DESC");
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$current_page = basename($_SERVER['PHP_SELF']);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function shortTitle($text, $limit = 45) {
    $text = trim((string)$text);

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

    return date('d.m.Y', $time);
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Yazıları | Premium Panel</title>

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
            --green: #16a34a;
            --orange: #f59e0b;
            --red: #ef4444;
            --purple: #6366f1;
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

        .clean-alert {
            border: 1px solid rgba(22, 163, 74, 0.14);
            background: rgba(22, 163, 74, 0.08);
            color: var(--green);
            border-radius: 16px;
            padding: 13px 16px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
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

        .blog-box {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 245px;
        }

        .blog-img-mini {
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

        .blog-img-mini img {
            width: 100%;
            height: 100%;
            border-radius: 14px;
            object-fit: cover;
        }

        .blog-title {
            font-weight: 800;
            color: var(--text);
            margin-bottom: 3px;
        }

        .blog-id {
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .category-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(99, 102, 241, 0.10);
            color: var(--purple);
            border: 1px solid rgba(99, 102, 241, 0.14);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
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

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(22, 163, 74, 0.10);
            color: var(--green);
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

        .action-btn.view {
            background: var(--info);
        }

        .action-btn.edit {
            background: var(--orange);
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

            .blog-title {
                font-size: 13px;
            }

            .blog-id {
                font-size: 11.5px;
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
                        <i class="fas fa-newspaper"></i>
                    </div>

                    <div>
                        <h1>Blog Yazıları</h1>
                        <p>Sistemdəki bütün məqalələrin siyahısı və idarəetməsi.</p>
                    </div>
                </div>

                <a href="ad_blog.php" class="btn-add">
                    <i class="fas fa-plus-circle"></i>
                    Yeni Blog Yazısı
                </a>
            </div>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="clean-alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    Yazı uğurla silindi!
                </div>
            <?php endif; ?>

            <div class="clean-card">
                <div class="clean-card-header">
                    <div>
                        <h2>Blog siyahısı</h2>
                        <span>Əlavə edilmiş bütün blog yazıları burada göstərilir.</span>
                    </div>
                </div>

                <div class="clean-card-body">

                    <?php if (empty($posts)): ?>
                        <div class="empty-box">
                            <i class="fas fa-inbox"></i>
                            Hələ blog yazısı əlavə olunmayıb.
                        </div>
                    <?php else: ?>

                        <table id="blogTable" class="table table-hover dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Məzmun Başlığı</th>
                                    <th>Kateqoriya</th>
                                    <th>Tarix</th>
                                    <th>Status</th>
                                    <th class="text-right">Əməliyyat</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($posts as $post):
                                    $imgPath = (!empty($post['image'])) ? '../' . $post['image'] : '';
                                ?>
                                    <tr>
                                        <td>
                                            <div class="blog-box">
                                                <div class="blog-img-mini">
                                                    <?php if ($imgPath && file_exists($imgPath)): ?>
                                                        <img src="<?= e($imgPath) ?>" alt="<?= e($post['title'] ?? 'Blog') ?>">
                                                    <?php else: ?>
                                                        <i class="fas fa-image"></i>
                                                    <?php endif; ?>
                                                </div>

                                                <div>
                                                    <div class="blog-title" title="<?= e($post['title'] ?? '-') ?>">
                                                        <?= e(shortTitle($post['title'] ?? '-', 45)) ?>
                                                    </div>
                                                    <div class="blog-id">
                                                        ID: #<?= e($post['id'] ?? '-') ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="category-badge">
                                                <i class="fas fa-tag"></i>
                                                <?= e($post['category'] ?? '-') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="date-text">
                                                <i class="far fa-calendar-alt"></i>
                                                <?= e(formatDateAz($post['publish_date'] ?? null)) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="status-badge">
                                                <i class="fas fa-circle-check"></i>
                                                Yayında
                                            </span>
                                        </td>

                                        <td class="text-right">
                                            <div class="action-buttons">
                                                <a href="blog_detail.php?id=<?= e($post['id'] ?? '') ?>" class="action-btn view" title="Bax">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <a href="edit_blog.php?id=<?= e($post['id'] ?? '') ?>" class="action-btn edit" title="Redaktə et">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <a onclick="return confirm('Bu yazını silmək istədiyinizdən əminsiniz?')"
                                                   href="blog.php?delete=<?= e($post['id'] ?? '') ?>"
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    $('#blogTable').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[2, "desc"]],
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