<?php
session_start();
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "config/db.php"; // PDO connection

$success = '';
$error = '';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0) die("Məqalə tapılmadı!");

// Mövcud yazını götür
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$post) die("Məqalə tapılmadı!");

$upload_dir = __DIR__ . "/uploads/";
if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $excerpt = $_POST['excerpt'] ?? '';
    $content = $_POST['content'] ?? '';
    $category = $_POST['category'] ?? '';
    $publish_date = $_POST['publish_date'] ?? date('Y-m-d');

    $image = $post['image'];
    $pdf_file = $post['pdf_file'];

    // Şəkil yeniləmə
    if(isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0){
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if(in_array($ext, $allowed)){
            $img_filename = 'uploads/' . time() . '_img.' . $ext;
            if(move_uploaded_file($_FILES['image_file']['tmp_name'], __DIR__ . '/' . $img_filename)){
                $image = $img_filename;
            }
        }
    }

    // PDF yeniləmə
    if(isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0){
        $pdf_ext = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));
        if($pdf_ext === 'pdf'){
            $pdf_filename = 'uploads/' . time() . '_doc.pdf';
            if(move_uploaded_file($_FILES['pdf_file']['tmp_name'], __DIR__ . '/' . $pdf_filename)){
                $pdf_file = $pdf_filename;
            }
        }
    }

    if($title && $content && $category){
        $stmt = $pdo->prepare("UPDATE blog_posts SET title=?, excerpt=?, content=?, category=?, publish_date=?, image=?, pdf_file=? WHERE id=?");
        if($stmt->execute([$title, $excerpt, $content, $category, $publish_date, $image, $pdf_file, $id])){
            $success = "Məqalə uğurla yeniləndi!";
            // Yenilənmiş məlumatları təkrar yüklə
            $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Xəta baş verdi!";
        }
    } else {
        $error = "Başlıq, məzmun və kateqoriya boş ola bilməz!";
    }
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Redaktə Et | NETMERGE Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
<link rel="icon" type="image/png" href="https://netmergegroup.az/images/favicon.png">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
.card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
.form-control { border-radius: 8px; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; }
.btn-modern { border-radius: 8px; padding: 0.7rem 1.5rem; font-weight: 600; transition: 0.3s; }
.current-asset { background: #f1f5f9; padding: 10px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #e2e8f0; }
.ck-editor__editable { min-height: 350px; }
.asset-label { font-size: 0.8rem; font-weight: bold; color: #64748b; text-transform: uppercase; }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php include "dashboard.php"; ?>

<div class="content-wrapper p-4">
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h3 class="font-weight-bold text-dark">Məqaləni Redaktə Et</h3>
            <p class="text-muted small">ID: #<?= $id ?> | Son yenilənmə: <?= date('d.m.Y H:i') ?></p>
        </div>
    </div>

<form method="POST" enctype="multipart/form-data">
<div class="row">
<div class="col-md-8">
<div class="card card-body shadow-sm">
    <div class="form-group mb-4">
        <label>Başlıq</label>
        <input type="text" name="title" class="form-control form-control-lg" value="<?= htmlspecialchars($post['title']) ?>" required>
    </div>

    <div class="form-group mb-4">
        <label>Qısa Xülasə</label>
        <textarea name="excerpt" class="form-control" rows="2"><?= htmlspecialchars($post['excerpt']) ?></textarea>
    </div>

    <div class="form-group mb-0">
        <label>Tam Məzmun</label>
        <textarea name="content" id="editor"><?= htmlspecialchars($post['content']) ?></textarea>
    </div>
</div>
</div>

<div class="col-md-4">
<div class="card card-body shadow-sm mb-4">
    <div class="form-group mb-3">
        <label><i class="fas fa-tag mr-2"></i>Kateqoriya</label>
        <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($post['category']) ?>" required>
    </div>
    <div class="form-group mb-0">
        <label><i class="fas fa-calendar-alt mr-2"></i>Tarix</label>
        <input type="date" name="publish_date" class="form-control" value="<?= $post['publish_date'] ?>" required>
    </div>
</div>

<div class="card card-body shadow-sm mb-4">
    <label><i class="fas fa-image mr-2"></i>Əsas Şəkil</label>
    <?php if($post['image']): ?>
    <div class="current-asset">
        <span class="asset-label">Mövcud Şəkil:</span>
        <img src="<?= $post['image'] ?>" class="img-fluid rounded mt-2 d-block shadow-sm">
    </div>
    <?php endif; ?>
    <input type="file" name="image_file" class="form-control-file mt-2" accept="image/*">
    <small class="text-muted">Dəyişmək istəmirsinizsə boş buraxın.</small>

    <hr>

    <label><i class="fas fa-file-pdf mr-2"></i>PDF Sənəd</label>
    <?php if($post['pdf_file']): ?>
    <div class="current-asset">
        <span class="asset-label">Mövcud PDF:</span>
        <div class="mt-1">
            <a href="<?= $post['pdf_file'] ?>" target="_blank" class="text-danger"><i class="fas fa-file-pdf"></i> Faylı gör</a>
        </div>
    </div>
    <?php endif; ?>
    <input type="file" name="pdf_file" class="form-control-file mt-2" accept=".pdf">
</div>

<div class="sticky-top" style="top:20px;">
    <button type="submit" class="btn btn-primary btn-block btn-modern shadow"><i class="fas fa-check-circle mr-2"></i>Dəyişiklikləri Saxla</button>
    <a href="blog.php" class="btn btn-light btn-block btn-modern mt-2 border">Geri Qayıt</a>
</div>

</div>
</div>
</form>
</div>
</div>
</div>

<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>

<script>
ClassicEditor.create(document.querySelector('#editor')).catch(error=>console.error(error));

<?php if($success): ?>
Swal.fire({icon:'success',title:'Yeniləndi',text:'<?= $success ?>',confirmButtonColor:'#007bff'});
<?php endif; ?>

<?php if($error): ?>
Swal.fire({icon:'error',title:'Xəta',text:'<?= $error ?>'});
<?php endif; ?>
</script>

</body>
</html>