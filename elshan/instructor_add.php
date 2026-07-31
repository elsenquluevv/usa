<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

include '../config/db.php'; // PDO burada

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $instructor_code = $_POST['instructor_code'] ?? ''; // Artıq formdan gəlir
    $full_name = $_POST['full_name'] ?? '';
    $specialty = $_POST['specialty'] ?? NULL;
    $experience = $_POST['experience'] ?? NULL;
    $country = $_POST['country'] ?? NULL;
    $credential_level = $_POST['credential_level'] ?? NULL;
    $credential_expiry_date = !empty($_POST['credential_expiry_date']) ? $_POST['credential_expiry_date'] : NULL;
    $status = 'active';

    // Slug yaratmaq funksiyası
    function createSlug($string, $pdo){
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
        $original_slug = $slug;
        $i = 1;
        $stmt = $pdo->prepare("SELECT id FROM instructors WHERE profile_slug = ?");
        $stmt->execute([$slug]);
        while($stmt->rowCount() > 0){
            $slug = $original_slug . '-' . $i;
            $i++;
            $stmt->execute([$slug]);
        }
        return $slug;
    }

    $slug = createSlug($full_name, $pdo);

    $image_path = NULL;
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

    // PDO INSERT
    $sql = "INSERT INTO instructors 
            (instructor_code, full_name, specialty, experience, country, credential_level, credential_expiry_date, profile_image, profile_slug, status) 
            VALUES (:instructor_code, :full_name, :specialty, :experience, :country, :credential_level, :credential_expiry_date, :profile_image, :slug, :status)";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        ':instructor_code'       => $instructor_code,
        ':full_name'             => $full_name,
        ':specialty'             => $specialty,
        ':experience'            => $experience,
        ':country'               => $country,
        ':credential_level'      => $credential_level,
        ':credential_expiry_date' => $credential_expiry_date,
        ':profile_image'         => $image_path,
        ':slug'                  => $slug,
        ':status'                => $status
    ]);

    $message = $result ? "success" : "error";
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Müəllim | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">

    <style>
        :root {
            --primary: #6366f1;
            --bg-body: #f9fafb;
            --bg-card: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --radius: 16px;
            --input-bg: #ffffff;
        }
        [data-theme="dark"] {
            --bg-body: #0b0f1a;
            --bg-card: #151b28;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border: #242b3d;
            --input-bg: #1e2533;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: var(--text-main); transition: all 0.3s ease; }
        .content-wrapper { background: transparent !important; margin-left: 280px !important; }
        @media (max-width: 991px) { .content-wrapper { margin-left: 0 !important; } }
        .glass-card { background: var(--bg-card); border:1px solid var(--border); border-radius: var(--radius); padding:1.8rem; margin-bottom:1.5rem; }
        .form-control { background-color: var(--input-bg); border:1px solid var(--border); border-radius:12px; padding:12px 15px; color: var(--text-main); }
        .form-control:focus { border-color: var(--primary); box-shadow:0 0 0 4px rgba(99,102,241,0.1); }
        label { font-weight:700; font-size:0.75rem; text-transform:uppercase; color: var(--text-muted); margin-bottom:10px; display:block; }
        .upload-zone { border:2px dashed var(--border); border-radius:15px; padding:35px 20px; text-align:center; cursor:pointer; background: var(--input-bg); transition:0.3s; }
        .upload-zone:hover { border-color: var(--primary); background: rgba(99,102,241,0.03); }
        .btn-primary { background: var(--primary); border:none; padding:14px; border-radius:12px; font-weight:700; }
        .section-header { font-size: 0.85rem; font-weight: 800; color: var(--primary); margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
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
                        <h1 class="font-weight-800 h3 mb-1">Yeni Təlimçi Əlavə Et</h1>
                        <p class="text-muted small">Sistemə yeni təlimçi daxil edin</p>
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
                        <i class="fas fa-check-circle fa-lg mr-3"></i> <div><b>Uğurlu!</b> Təlimçi məlumatları yadda saxlanıldı.</div>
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
                                <div class="section-header"><i class="fas fa-user-tie"></i> Əsas Məlumatlar</div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Expert ID / Instructor Code</label>
                                            <input type="text" class="form-control" name="instructor_code" placeholder="Məs: INST-123456" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Ad və Soyad</label>
                                            <input type="text" class="form-control" name="full_name" placeholder="Məs: Elşən Quluyev" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label>İxtisas / Specialty</label>
                                            <input type="text" class="form-control" name="specialty" placeholder="Məs: Data Science">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Təcrübə</label>
                                            <input type="text" class="form-control" name="experience" placeholder="Məs: 5 il">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Sertifikat Səviyyəsi (Credential Level)</label>
                                            <input type="text" class="form-control" name="credential_level" placeholder="Məs: Professional Coach">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label>Sertifikat Bitmə Tarixi</label>
                                            <input type="date" class="form-control" name="credential_expiry_date">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <label>Ölkə</label>
                                    <input type="text" class="form-control" name="country" placeholder="Məs: Azərbaycan">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="glass-card">
                                <div class="section-header"><i class="fas fa-camera"></i> Profil Şəkli</div>
                                <div class="upload-zone" onclick="document.getElementById('imgInp').click()">
                                    <i class="fas fa-cloud-arrow-up fa-3x mb-3 text-primary" style="opacity:0.5;"></i>
                                    <p class="small font-weight-bold mb-1">Şəkil seçmək üçün klikləyin</p>
                                    <p class="text-muted extra-small" style="font-size:11px;">JPG, PNG, WebP (Max: 2MB)</p>
                                    <input type='file' id="imgInp" name="profile_image" class="d-none" accept="image/*" />
                                    <img id="preview" src="#" alt="Ön baxış" class="img-fluid mt-3 d-none shadow-sm" style="border-radius:12px; border:1px solid var(--border)">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block shadow-lg mt-4">
                                <i class="fas fa-paper-plane mr-2"></i> Təlimçini Yadda Saxla
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
        <br><br>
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
    if(file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }
}

function applyTheme() {
    const theme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', theme);
}
applyTheme();
window.addEventListener('storage', applyTheme);
</script>
</body>
</html>