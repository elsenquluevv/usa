<?php
session_start();
include '../db.php'; 

// Login yoxlaması
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);

// Cooperation messages çək
$query = "SELECT * FROM cooperation_messages ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Əməkdaşlıq Mesajları | Premium Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">

    <style>
        :root {
            --primary: #6366f1;
            --primary-soft: rgba(99, 102, 241, 0.1);
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #f1f5f9;
            --radius: 16px;
        }

        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border: #334155;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        .content-wrapper { background: transparent !important; padding-top: 20px; }

        /* Modern Card */
        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            padding: 1.5rem;
        }

        /* Table Styling */
        .table { border-collapse: separate; border-spacing: 0 8px; width: 100% !important; }
        .table thead th {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
            padding: 12px 20px;
        }
        .table tbody tr {
            background: var(--bg-card);
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .table tbody tr:hover {
            transform: scale(1.005);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.08);
            z-index: 10;
        }
        .table td {
            vertical-align: middle !important;
            padding: 16px 20px;
            border-top: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
        }
        .table td:first-child { border-left: 1px solid var(--border) !important; border-radius: 12px 0 0 12px; }
        .table td:last-child { border-right: 1px solid var(--border) !important; border-radius: 0 12px 12px 0; }

        /* User Info Styling */
        .user-info { display: flex; align-items: center; gap: 12px; }
        .avatar-circle {
            width: 38px; height: 38px;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.9rem;
        }
        .name-wrapper { display: flex; flex-direction: column; }
        .user-name { font-weight: 700; color: var(--text-main); font-size: 0.95rem; line-height: 1.2; }
        .user-email { font-size: 0.8rem; color: var(--text-muted); }

        /* Badges */
        .badge-soft {
            padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 0.75rem;
        }
        .badge-soft-primary { background: var(--primary-soft); color: var(--primary); }
        .badge-soft-secondary { background: #f3f4f6; color: #4b5563; }

        /* DataTables Customization */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important; border-color: var(--primary) !important; color: white !important; border-radius: 8px;
        }
        .dataTables_filter input {
            border: 1px solid var(--border); border-radius: 10px; padding: 6px 12px; outline: none; background: var(--bg-card); color: var(--text-main);
        }
        
        .btn-view {
            background: var(--primary-soft); color: var(--primary); border: none;
            padding: 8px 15px; border-radius: 10px; font-size: 0.85rem; font-weight: 600;
            transition: 0.3s;
        }
        .btn-view:hover { background: var(--primary); color: white; }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">
    <?php include "dashboard.php"; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid px-md-5">
                <div class="row align-items-end">
                    <div class="col-sm-6">
                        <span class="text-primary font-weight-bold" style="letter-spacing: 1px; font-size: 0.8rem;">CRM PANEL</span>
                        <h1 class="font-weight-800 m-0" style="font-size: 1.8rem; color: var(--text-main);">
                            Əməkdaşlıq Sorğuları
                        </h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid px-md-5">
                <div class="glass-card mt-4">
                    <table id="cooperationTable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Müştəri</th>
                                <th>Şirkət</th>
                                <th>Mənbə</th>
                                <th>Tarix</th>
                                <th class="text-right">Əməliyyat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)) { 
                                $firstLetter = mb_substr($row['fullname'], 0, 1);
                            ?>
                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <div class="avatar-circle"><?= $firstLetter ?></div>
                                            <div class="name-wrapper">
                                                <span class="user-name"><?= htmlspecialchars($row['fullname']) ?></span>
                                                <span class="user-email"><?= htmlspecialchars($row['email']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-weight-600" style="font-size: 0.9rem;"><?= htmlspecialchars($row['company']) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge-soft badge-soft-primary">
                                            <i class="fas fa-link mr-1"></i> <?= htmlspecialchars($row['page_source']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted small">
                                            <i class="far fa-clock mr-1"></i> <?= date("d.m.Y H:i", strtotime($row['created_at'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <button class="btn-view" 
                                                onclick="viewMessage('<?= addslashes(htmlspecialchars($row['fullname'])) ?>', '<?= addslashes(nl2br(htmlspecialchars($row['message']))) ?>')">
                                            Detallı Bax
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 20px 50px rgba(0,0,0,0.1);">
            <div class="modal-header" style="border: none; padding: 25px 25px 10px 25px;">
                <h5 class="modal-title font-weight-800" id="modalName"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 10px 25px 25px 25px;">
                <p class="text-muted mb-2 small text-uppercase font-weight-bold">Mesaj:</p>
                <div id="modalMessage" style="background: #f8fafc; padding: 20px; border-radius: 12px; color: #334155; line-height: 1.6;"></div>
            </div>
            <div class="modal-footer" style="border: none;">
                <button type="button" class="btn btn-light" style="border-radius: 10px; font-weight: 600;" data-dismiss="modal">Bağla</button>
            </div>
        </div>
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
    $('#cooperationTable').DataTable({
        "responsive": true,
        "autoWidth": false,
        "order": [[3, "desc"]], // Tarixə görə sırala
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/az.json"
        },
        "pageLength": 10,
        "dom": '<"d-flex justify-content-between align-items-center mb-3"f>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
    });
});

function viewMessage(name, message) {
    $('#modalName').text(name);
    $('#modalMessage').html(message);
    $('#messageModal').modal('show');
}

// Tema tətbiqi
function applyTheme() {
    const theme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', theme);
}
applyTheme();
</script>

</body>
</html>