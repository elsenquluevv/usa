<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

include '../config/db.php'; // PDO burada

$id = $_GET['id'] ?? null;
if(!$id) die("Təlimçi tapılmadı!");

// Təlimçi məlumatını çəkmək
$stmt = $pdo->prepare("SELECT * FROM instructors WHERE id = ?");
$stmt->execute([$id]);
$instructor = $stmt->fetch();
if(!$instructor) die("Təlimçi tapılmadı!");

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $specialty = $_POST['specialty'] ?? NULL;
    $experience = $_POST['experience'] ?? NULL;
    $country = $_POST['country'] ?? NULL;
    $status = $_POST['status'] ?? 'active';

    // Slug yaratmaq funksiyası
    function createSlug($string, $pdo, $current_id){
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
        $original_slug = $slug;
        $i = 1;
        $stmt = $pdo->prepare("SELECT id FROM instructors WHERE profile_slug = ? AND id != ?");
        $stmt->execute([$slug, $current_id]);
        while($stmt->rowCount() > 0){
            $slug = $original_slug . '-' . $i;
            $i++;
            $stmt->execute([$slug, $current_id]);
        }
        return $slug;
    }

    $slug = createSlug($full_name, $pdo, $id);

    // Şəkil yükləmə
    $image_path = $instructor['profile_image'];
    if(isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0){
        $upload_dir = '../uploads/instructors/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if(in_array($ext, $allowed)){
            $new_name = time().'_'.uniqid().'.'.$ext;
            if(move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_dir.$new_name)){
                $image_path = 'uploads/instructors/'.$new_name;
            }
        }
    }

    // UPDATE
    $sql = "UPDATE instructors SET
                full_name = :full_name,
                specialty = :specialty,
                experience = :experience,
                country = :country,
                profile_image = :profile_image,
                profile_slug = :slug,
                status = :status
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        ':full_name'     => $full_name,
        ':specialty'     => $specialty,
        ':experience'    => $experience,
        ':country'       => $country,
        ':profile_image' => $image_path,
        ':slug'          => $slug,
        ':status'        => $status,
        ':id'            => $id
    ]);

    $message = $success ? 'success' : 'error';

    // Yenilənmiş məlumatı götür
    $stmt = $pdo->prepare("SELECT * FROM instructors WHERE id = ?");
    $stmt->execute([$id]);
    $instructor = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Təlimçi Redaktə Et | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">

    <style>
        :root { --primary:#6366f1; --bg-body:#f9fafb; --bg-card:#fff; --text-main:#111827; --text-muted:#6b7280; --border:#e5e7eb; --radius:16px; --input-bg:#fff; }
        [data-theme="dark"] { --bg-body:#0b0f1a; --bg-card:#151b28; --text-main:#f3f4f6; --text-muted:#9ca3af; --border:#242b3d; --input-bg:#1e2533; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background-color:var(--bg-body); color:var(--text-main); transition:all .3s; }
        .content-wrapper { background:transparent !important; margin-left:280px !important; }
        @media(max-width:991px){.content-wrapper{margin-left:0 !important;}}
        .glass-card { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:1.8rem; margin-bottom:1.5rem; }
        .form-control { background-color:var(--input-bg); border:1px solid var(--border); border-radius:12px; padding:12px 15px; color:var(--text-main); }
        .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 4px rgba(99,102,241,0.1); }
        label { font-weight:700; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted); margin-bottom:10px; display:block; }
        .upload-zone { border:2px dashed var(--border); border-radius:15px; padding:35px 20px; text-align:center; cursor:pointer; background:var(--input-bg); transition:0.3s; }
        .upload-zone:hover { border-color:var(--primary); background: rgba(99,102,241,0.03); }
        .btn-primary { background: var(--primary); border:none; padding:14px; border-radius:12px; font-weight:700; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
<?php include 'dashboard.php'; ?>

<div class="content-wrapper">
    <section class="content-header px-md-5 pt-4">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="font-weight-800 h3 mb-1">Təlimçi Redaktə Et</h1>
                    <p class="text-muted small">Mövcud təlimçi məlumatlarını yeniləyin</p>
                </div>
                <div class="col-sm-6 text-sm-right mt-3 mt-sm-0">
                    <a href="instructors.php" class="btn btn-light shadow-sm" style="border-radius:10px; font-weight:600; border:1px solid var(--border)">
                        <i class="fas fa-arrow-left mr-2"></i> Geri qayıt
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content px-md-5">
        <div class="container-fluid">
            <?php if($message == 'success'): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4 d-flex align-items-center" style="border-radius:12px; background:#10b981; color:white;">
                    <i class="fas fa-check-circle fa-lg mr-3"></i> <div><b>Uğurlu!</b> Təlimçi məlumatları yeniləndi.</div>
                </div>
            <?php elseif($message == 'error'): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center" style="border-radius:12px;">
                    <i class="fas fa-exclamation-circle fa-lg mr-3"></i> <div>Xəta baş verdi. Yenidən cəhd edin.</div>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="glass-card">
                            <div class="form-group mb-4">
                                <label>Ad və Soyad</label>
                                <input type="text" class="form-control form-control-lg" name="full_name" value="<?= htmlspecialchars($instructor['full_name']) ?>" required>
                            </div>
                            <div class="form-group mb-4">
                                <label>İxtisas / Specialty</label>
                                <input type="text" class="form-control" name="specialty" value="<?= htmlspecialchars($instructor['specialty']) ?>">
                            </div>
                            <div class="form-group mb-4">
                                <label>Təcrübə</label>
                                <input type="text" class="form-control" name="experience" value="<?= htmlspecialchars($instructor['experience']) ?>">
                            </div>
                            <div class="form-group mb-4">
                                <label>Ölkə</label>
                                <input type="text" class="form-control" name="country" value="<?= htmlspecialchars($instructor['country']) ?>">
                            </div>
                            <div class="form-group mb-4">
                                <label>Status</label>
                                <select class="form-control" name="status">
                                    <option value="active" <?= $instructor['status']=='active'?'selected':'' ?>>Aktiv</option>
                                    <option value="inactive" <?= $instructor['status']=='inactive'?'selected':'' ?>>Deaktiv</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="glass-card">
                            <div class="upload-zone" onclick="document.getElementById('imgInp').click()">
                                <i class="fas fa-cloud-arrow-up fa-3x mb-3 text-primary" style="opacity:0.5;"></i>
                                <p class="small font-weight-bold mb-1">Şəkil seçmək üçün klikləyin</p>
                                <input type='file' id="imgInp" name="profile_image" class="d-none" accept="image/*" />
                                <img id="preview" src="<?= !empty($instructor['profile_image']) ? '../'.$instructor['profile_image'] : '#' ?>" alt="Ön baxış" class="img-fluid mt-3 <?= !empty($instructor['profile_image']) ? '' : 'd-none' ?>" style="border-radius:12px; border:1px solid var(--border)">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block shadow-lg mt-4">
                                <i class="fas fa-save mr-2"></i> Dəyişiklikləri Saxla
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
</div>

<?php include "footer.php"; ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
const imgInp = document.getElementById('imgInp');
const preview = document.getElementById('preview');
imgInp.onchange = evt => {
    const [file] = imgInp.files;
    if(file){
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }
}

function applyTheme(){
    const theme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', theme);
}
applyTheme();
window.addEventListener('storage', applyTheme);
</script>
</body>
</html>