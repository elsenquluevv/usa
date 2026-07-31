<?php
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);

if(!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1){
    header("Location: index.php");
    exit;
}

require_once "config/db.php"; // PDO connection

$success = '';
$error = '';

// Slug funksiyası
function create_slug($string, $pdo) {
    $slug = trim($string);
    $slug = mb_strtolower($slug, 'UTF-8');
    $search  = ['ə','ö','ü','ğ','ç','ş','ı'];
    $replace = ['e','o','u','g','c','s','i'];
    $slug = str_replace($search, $replace, $slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');

    // Unikallığı yoxla
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE slug = ?");
    $stmt->execute([$slug]);
    $count = 1;
    $original_slug = $slug;
    while($stmt->fetchColumn() > 0){
        $slug = $original_slug.'-'.$count;
        $stmt->execute([$slug]);
        $count++;
    }
    return $slug;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'] ?? '';
    $excerpt = $_POST['excerpt'] ?? '';
    $content = $_POST['content'] ?? '';
    $category = $_POST['category'] ?? '';
    $publish_date = $_POST['publish_date'] ?? date('Y-m-d');

    if(!$title || !$content || !$category){
        $error = "Zəhmət olmasa başlıq, məzmun və kateqoriya sahələrini doldurun!";
    }

    $slug = create_slug($title, $pdo);

    $upload_dir = __DIR__ . "/uploads/";
    if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    $image = null;
    $pdf_file = null;

    // Şəkil
    if(isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0){
        $img_name = time().'_'.preg_replace('/[^a-zA-Z0-9\.]/','_',$_FILES['image_file']['name']);
        if(move_uploaded_file($_FILES['image_file']['tmp_name'],$upload_dir.$img_name)){
            $image = 'uploads/'.$img_name;
        }
    }

    // PDF
    if(isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0){
        $pdf_name = time().'_'.preg_replace('/[^a-zA-Z0-9\.]/','_',$_FILES['pdf_file']['name']);
        if(move_uploaded_file($_FILES['pdf_file']['tmp_name'],$upload_dir.$pdf_name)){
            $pdf_file = 'uploads/'.$pdf_name;
        }
    }

    if(!$error){
        $stmt = $pdo->prepare("INSERT INTO blog_posts 
            (title, excerpt, content, category, publish_date, image, pdf_file, slug, read_time) 
            VALUES (:title, :excerpt, :content, :category, :publish_date, :image, :pdf_file, :slug, NULL)");
        $stmt->execute([
            ':title' => $title,
            ':excerpt' => $excerpt,
            ':content' => $content,
            ':category' => $category,
            ':publish_date' => $publish_date,
            ':image' => $image,
            ':pdf_file' => $pdf_file,
            ':slug' => $slug
        ]);

        $success = "Məqalə və fayllar uğurla yadda saxlanıldı!";
    }
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yeni Blog | NETMERGE Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
<link rel="icon" type="image/png" href="https://netmergegroup.az/images/favicon.png">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; color: #333; }
.content-wrapper { background-color: #f8f9fa; }
.card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-bottom: 2rem; }
.card-header { background: #fff; border-bottom: 1px solid #f0f0f0; padding: 1.25rem; border-radius: 12px 12px 0 0 !important; }
.card-title { font-weight: 600; font-size: 1.1rem; color: #2c3e50; }
.form-control { border-radius: 8px; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; transition: all 0.2s; }
.form-control:focus { border-color: #3498db; box-shadow: 0 0 0 3px rgba(52,152,219,0.1); }
label { font-weight: 500; color: #4a5568; margin-bottom: 0.5rem; }
.btn-modern { border-radius: 8px; padding: 0.7rem 1.5rem; font-weight: 600; transition: 0.3s; }
.custom-file-box { border: 2px dashed #cbd5e0; border-radius: 10px; padding: 20px; text-align: center; background: #fff; cursor: pointer; transition: 0.3s; }
.custom-file-box:hover { border-color: #3498db; background: #f7fafc; }
.ck-editor__editable { min-height: 350px; }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php include "dashboard.php"; ?>

<div class="content-wrapper p-4">
<div class="container-fluid">
<form method="POST" enctype="multipart/form-data" id="blogForm">
<div class="row">
<div class="col-md-8">
<div class="card card-body shadow-sm">
    <div class="form-group mb-4">
        <label>Başlıq</label>
        <input type="text" name="title" class="form-control form-control-lg" placeholder="Məqalə başlığını bura yazın..." required>
    </div>
    <div class="form-group mb-4">
        <label>Qısa Xülasə (Excerpt)</label>
        <textarea name="excerpt" class="form-control" rows="2" placeholder="Giriş mətni..."></textarea>
    </div>
    <div class="form-group mb-0">
        <label>Tam Məzmun</label>
        <textarea name="content" id="editor"></textarea>
    </div>
</div>
</div>

<div class="col-md-4">
<div class="card card-body shadow-sm">
    <div class="form-group mb-4">
        <label><i class="fas fa-tag mr-2"></i>Kateqoriya</label>
        <input type="text" name="category" class="form-control" placeholder="Məs: Texnologiya" required>
    </div>
    <div class="form-group mb-0">
        <label><i class="fas fa-calendar-day mr-2"></i>Dərc Tarixi</label>
        <input type="date" name="publish_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
    </div>
</div>

<div class="card card-body shadow-sm">
    <label><i class="fas fa-image mr-2"></i>Əsas Şəkil</label>
    <div class="custom-file-box" onclick="document.getElementById('image_file').click()">
        <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
        <p class="small mb-0 text-muted">Klikləyin və ya faylı bura atın</p>
        <input type="file" name="image_file" id="image_file" hidden accept="image/*">
    </div>
    <div id="imgPreview" class="mt-2 text-center" style="display:none;">
        <img src="" class="img-fluid rounded border shadow-sm" style="max-height: 120px;">
    </div>

    <hr>

    <label><i class="fas fa-file-pdf mr-2"></i>PDF Sənəd (Opsional)</label>
    <input type="file" name="pdf_file" class="form-control-file" accept=".pdf">
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary btn-block btn-modern shadow">
        <i class="fas fa-save mr-2"></i>Yadda Saxla
    </button>
    <a href="blog.php" class="btn btn-outline-secondary btn-block btn-modern">
        Ləğv Et
    </a>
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
ClassicEditor.create(document.querySelector('#editor'), {
    toolbar: ['heading','|','bold','italic','link','bulletedList','numberedList','blockQuote','undo','redo']
}).catch(error=>{console.error(error);});

document.getElementById('image_file').onchange = function(evt){
    const [file] = this.files;
    if(file){
        const preview = document.querySelector('#imgPreview img');
        preview.src = URL.createObjectURL(file);
        document.getElementById('imgPreview').style.display = 'block';
    }
};

<?php if($success): ?>
Swal.fire({icon:'success',title:'Tamamlandı',text:'<?= $success ?>',confirmButtonColor:'#3498db'});
<?php endif; ?>
<?php if($error): ?>
Swal.fire({icon:'error',title:'Xəta',text:'<?= $error ?>',confirmButtonColor:'#e74c3c'});
<?php endif; ?>
</script>

</body>
</html>