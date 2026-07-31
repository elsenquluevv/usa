<?php
session_start();
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "config/db.php";

$success = '';
$error = '';

$uploadPath = "elshan/uploads/";
if(!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

// --- ID yoxla ---
$id = intval($_GET['id'] ?? 0);
if($id <= 0){
    die("Yanlış ID!");
}

// --- Mövcud məlumatları çəkmək ---
$stmt = $conn->prepare("SELECT * FROM alumni WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$alumni = $result->fetch_assoc();
if(!$alumni){
    die("Məzun tapılmadı!");
}

// --- POST olduqda update ---
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- IMAGE ---
    $image = $alumni['image'];
    if(!empty($_FILES['image']['name'])){
        $imgName = time().'_'.preg_replace('/[^a-zA-Z0-9\.]/','_', $_FILES['image']['name']);
        $imgTmp  = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(!in_array($ext, $allowed)){
            $error = "Şəkil formatı səhvdir (yalnız JPG, PNG, WEBP qəbul olunur)";
        } else {
            move_uploaded_file($imgTmp, $uploadPath.$imgName);
            $image = $uploadPath.$imgName;
        }
    }

    // --- PDF ---
    $cv = $alumni['cv_file'];
    if(!empty($_FILES['cv_file']['name'])){
        $cvName = time().'_'.preg_replace('/[^a-zA-Z0-9\.]/','_', $_FILES['cv_file']['name']);
        $cvTmp  = $_FILES['cv_file']['tmp_name'];
        $cvExt = strtolower(pathinfo($cvName, PATHINFO_EXTENSION));

        if($cvExt != "pdf"){
            $error = "Yalnız PDF faylı qəbul olunur";
        } else {
            move_uploaded_file($cvTmp, $uploadPath.$cvName);
            $cv = $uploadPath.$cvName;
        }
    }

    // --- FORM DATA ---
    $full_name = $_POST['full_name'];
    $workplace = $_POST['workplace'];
    $position = $_POST['position'];
    $experience_years = $_POST['experience_years'];
    $education = $_POST['education'];
    $certifications = $_POST['certifications'];
    $skills = $_POST['skills'];
    $languages = $_POST['languages'];
    $about = $_POST['about'];
    $linkedin = $_POST['linkedin'];

    if(!$error && $full_name){
        $stmt = $conn->prepare("
            UPDATE alumni SET
            full_name=?, workplace=?, position=?, experience_years=?,
            education=?, certifications=?, skills=?, languages=?, about=?,
            image=?, cv_file=?, linkedin=?
            WHERE id=?
        ");
        $stmt->bind_param(
            "ssssssssssssi",
            $full_name, $workplace, $position, $experience_years,
            $education, $certifications, $skills, $languages, $about,
            $image, $cv, $linkedin, $id
        );

        if($stmt->execute()){
            $success = "Məzun məlumatları uğurla yeniləndi";
            // məlumatları yeniləmək üçün yenidən çək
            $stmt = $conn->prepare("SELECT * FROM alumni WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $alumni = $stmt->get_result()->fetch_assoc();
        } else {
            $error = "Verilənlər bazasında xəta baş verdi!";
        }
    } else if(!$error){
        $error = "Zəhmət olmasa tam ad sahəsini doldurun!";
    }
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Məzun Redaktə | NETMERGE Admin</title>
<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .custom-file-box {
        border: 2px dashed #cbd5e0;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        background: #fff;
        cursor: pointer;
        transition: 0.3s;
    }
    .custom-file-box:hover { border-color: #3498db; background: #f7fafc; }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php include "dashboard.php"; ?>

<div class="content-wrapper p-4">
    <div class="container-fluid">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">

                <!-- Left column -->
                <div class="col-md-8">
                    <div class="card card-body shadow-sm">
                        <div class="form-group mb-3">
                            <label>Tam Ad Soyad *</label>
                            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($alumni['full_name']) ?>" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>LinkedIn Profil Linki</label>
                            <input type="url" name="linkedin" class="form-control" value="<?= htmlspecialchars($alumni['linkedin']) ?>">
                        </div>

                        <div class="form-group mb-3">
                            <label>Hazırki İş Yeri</label>
                            <input type="text" name="workplace" class="form-control" value="<?= htmlspecialchars($alumni['workplace']) ?>">
                        </div>

                        <div class="form-group mb-3">
                            <label>Vəzifə</label>
                            <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($alumni['position']) ?>">
                        </div>

                        <div class="form-group mb-3">
                            <label>Təcrübə Müddəti</label>
                            <input type="text" name="experience_years" class="form-control" value="<?= htmlspecialchars($alumni['experience_years']) ?>">
                        </div>

                        <div class="form-group mb-3">
                            <label>Təhsil</label>
                            <textarea name="education" class="form-control" rows="2"><?= htmlspecialchars($alumni['education']) ?></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label>Bacarıqlar (Vergüllə ayır)</label>
                            <textarea name="skills" class="form-control" rows="2"><?= htmlspecialchars($alumni['skills']) ?></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label>Sertifikatlar</label>
                            <textarea name="certifications" class="form-control" rows="2"><?= htmlspecialchars($alumni['certifications']) ?></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label>Dillər</label>
                            <input type="text" name="languages" class="form-control" value="<?= htmlspecialchars($alumni['languages']) ?>">
                        </div>

                        <div class="form-group mb-3">
                            <label>Haqqında (Qısa özət)</label>
                            <textarea name="about" class="form-control" rows="3"><?= htmlspecialchars($alumni['about']) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Right column -->
                <div class="col-md-4">
                    <div class="card card-body shadow-sm">
                        <label>Profil Şəkli (JPG/PNG)</label>
                        <div class="custom-file-box" onclick="document.getElementById('image_file').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                            <p class="small mb-0 text-muted">Klikləyin və ya faylı bura atın</p>
                            <input type="file" name="image" id="image_file" hidden accept="image/*">
                        </div>
                        <div id="imgPreview" class="mt-2 text-center">
                            <?php if($alumni['image']): ?>
                            <img src="<?= $alumni['image'] ?>" class="img-fluid rounded border shadow-sm" style="max-height: 120px;">
                            <?php else: ?>
                            <img src="" class="img-fluid rounded border shadow-sm" style="max-height: 120px; display:none;">
                            <?php endif; ?>
                        </div>

                        <hr>

                        <label>PDF CV Faylı (Opsional)</label>
                        <input type="file" name="cv_file" class="form-control-file" accept=".pdf">
                        <?php if($alumni['cv_file']): ?>
                        <p class="mt-2"><a href="<?= $alumni['cv_file'] ?>" target="_blank">Mövcud CV-ni bax</a></p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-2"></i>Yadda Saxla
                        </button>
                        <a href="alumni_list.php" class="btn btn-outline-secondary btn-block mt-2">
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

<script>
    // Şəkil önizləmə
    document.getElementById('image_file').onchange = function () {
        const [file] = this.files;
        if (file) {
            const preview = document.querySelector('#imgPreview img');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    };

    // SweetAlert mesajları
    <?php if($success): ?>
    Swal.fire({ icon:'success', title:'Tamamlandı', text:'<?= $success ?>', confirmButtonColor:'#3498db' });
    <?php endif; ?>
    <?php if($error): ?>
    Swal.fire({ icon:'error', title:'Xəta', text:'<?= $error ?>', confirmButtonColor:'#e74c3c' });
    <?php endif; ?>
</script>

</body>
</html>
