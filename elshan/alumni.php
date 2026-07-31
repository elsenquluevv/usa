<?php
session_start();
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

include '../db.php';
$activePage = 'alumni';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Məzunlar | Admin Panel</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

<style>
:root {
    --primary: #6366f1;
    --bg-body: #f9fafb;
    --bg-card: #ffffff;
    --text-main: #111827;
    --text-muted: #6b7280;
    --border: #e5e7eb;
    --radius-lg: 16px;
}
body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: var(--text-main); }
.custom-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow:0 4px 6px rgba(0,0,0,0.05); overflow:hidden; }
.table thead th { background: rgba(0,0,0,0.02); color: var(--text-muted); border-bottom:1px solid var(--border) !important; font-size:0.75rem; text-transform:uppercase; padding:1.2rem !important; }
.table tbody td { border-bottom:1px solid var(--border) !important; padding:1rem 1.2rem !important; vertical-align:middle; }
.program-img-container { width:50px; height:50px; border-radius:10px; overflow:hidden; border:2px solid var(--border); margin-right:10px; }
.program-img { width:100%; height:100%; object-fit:cover; }
.btn-action { width:36px; height:36px; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; transition:0.2s; background:rgba(0,0,0,0.03); color:var(--text-muted); border:1px solid var(--border); }
.btn-action:hover { background: var(--primary); color:white !important; }
.btn-action.delete:hover { background:#ef4444; }
</style>

</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<?php include 'dashboard.php'; ?>

<div class="content-wrapper">
<div class="container-fluid px-md-5 mt-4">

<div class="row mb-4 align-items-center">
    <div class="col-sm-6">
        <h1 class="font-weight-800 h3 mb-1">Məzunlar</h1>
        <p class="text-muted small">Admin paneldə məzunların idarə olunması</p>
    </div>
    <div class="col-sm-6 text-right">
        <a href="alumni_add.php" class="btn btn-primary px-4 py-2" style="border-radius:12px; font-weight:600">
            <i class="fas fa-plus-circle mr-2"></i> Yeni Məzun
        </a>
    </div>
</div>

<div class="custom-card mb-5">
    <div class="card-body p-2">

        <table id="alumniTable" class="table dt-responsive nowrap w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Məzun</th>
                    <th>Vəzifə / İş yeri</th>
                    <th>Təhsil / Bacarıqlar</th>
                    
                    <th class="text-right">Əməliyyat</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM alumni ORDER BY id DESC";
            $result = $conn->query($sql);
            $i = 1;
            while($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                       <div class="d-flex align-items-center">
    <div class="program-img-container">
        <?php if(!empty($row['image'])): ?>
            <img src="<?= $row['image'] ?>" class="program-img">
        <?php else: ?>
            <i class="fas fa-user text-muted"></i>
        <?php endif; ?>
    </div>
   
</div>




                            <div>
                                <b><?= htmlspecialchars($row['full_name']) ?></b><br>
                                <small class="text-muted"><?= htmlspecialchars($row['workplace']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <?= htmlspecialchars($row['position']) ?><br>
                        <small class="text-muted"><?= htmlspecialchars($row['experience_years']) ?> il təcrübə</small>
                    </td>
                    <td>
                        <small><?= htmlspecialchars($row['education']) ?></small><br>
                        <small class="text-muted"><?= htmlspecialchars($row['skills']) ?></small>
                    </td>
                    
                   
                    <td class="text-right">
                        <a href="edit_alumni.php?id=<?= $row['id'] ?>" class="btn-action mr-2"><i class="fas fa-edit"></i></a>
                        <a href="delete_alumni.php?id=<?= $row['id'] ?>" onclick="return confirm('Silmək istədiyinizə əminsiniz?')" class="btn-action delete"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

</div>
</div>
</div>

<?php include "footer.php"; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function(){
    $("#alumniTable").DataTable({
        responsive:true,
        autoWidth:false,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Azerbaijan.json",
            searchPlaceholder: "Məzun axtar..."
        }
    });
});
</script>

</body>
</html>
