<?php
session_start();
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $certificate_id = $_POST['certificate_id'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $course_name = $_POST['course_name'] ?? '';
    $issue_date = $_POST['issue_date'] ?? '';
    $status = $_POST['status'] ?? '';
    $country = $_POST['country'] ?? '';
    $instructor = $_POST['instructor'] ?? '';

    // Fayl upload (Sertifikat)
    $file_path = null;
    if (!empty($_FILES['certificate_file']['name'])) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $file_name = time() . "_cert_" . basename($_FILES['certificate_file']['name']);
        $target = $upload_dir . $file_name;

        $allowed = ['pdf','jpg','jpeg','png'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            die("❌ Yalnız PDF, JPG, JPEG və PNG icazəlidir!");
        }

        if (move_uploaded_file($_FILES['certificate_file']['tmp_name'], $target)) {
            $file_path = $file_name;
        }
    }

    // ID Card upload
    $idcard = null;
    if (!empty($_FILES['idcard_file']['name'])) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $idcard_name = time() . "_idcard_" . basename($_FILES['idcard_file']['name']);
        $idcard_target = $upload_dir . $idcard_name;

        $allowed_idcard = ['pdf','jpg','jpeg','png'];
        $idcard_ext = strtolower(pathinfo($idcard_name, PATHINFO_EXTENSION));

        if (!in_array($idcard_ext, $allowed_idcard)) {
            die("❌ ID Card üçün yalnız PDF, JPG, JPEG və PNG icazəlidir!");
        }

        if (move_uploaded_file($_FILES['idcard_file']['tmp_name'], $idcard_target)) {
            $idcard = $idcard_name;
        }
    }

    // PDO ilə insert
    $stmt = $pdo->prepare("
        INSERT INTO certificates
        (certificate_id, student_name, course_name, issue_date, status, country, instructor, file_path, idcard, created_at)
        VALUES (:certificate_id, :student_name, :course_name, :issue_date, :status, :country, :instructor, :file_path, :idcard, NOW())
    ");

    $stmt->execute([
        ':certificate_id' => $certificate_id,
        ':student_name' => $student_name,
        ':course_name' => $course_name,
        ':issue_date' => $issue_date,
        ':status' => $status,
        ':country' => $country,
        ':instructor' => $instructor,
        ':file_path' => $file_path,
        ':idcard' => $idcard
    ]);

    header("Location: certificates.php?added=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Yeni Sertifikat</title>

    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?php include "dashboard.php"; ?>

    <div class="content-wrapper p-4">

        <h3>Yeni Sertifikat</h3>
        <hr>

        <form method="POST" enctype="multipart/form-data" class="mt-4">

            <div class="form-group">
                <label>Sertifikat ID</label>
                <input type="text" name="certificate_id" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tələbə adı</label>
                <input type="text" name="student_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Kurs adı</label>
                <input type="text" name="course_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tarix</label>
                <input type="date" name="issue_date" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="active">Təsdiqlənib</option>
                    <option value="inactive">Gözləmədə</option>
                </select>
            </div>

            <div class="form-group">
                <label>Ölkə</label>
                <input type="text" name="country" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Müəllim</label>
                <input type="text" name="instructor" class="form-control">
            </div>

            <div class="form-group">
                <label>Fayl (PDF/JPG/PNG)</label>
                <input type="file" name="certificate_file" class="form-control">
            </div>

            <div class="form-group">
                <label>ID Card / Şəxsiyyət Vəsiqəsi (PDF/JPG/PNG)</label>
                <input type="file" name="idcard_file" class="form-control">
            </div>

            <button class="btn btn-success mt-3">Əlavə et</button>
            <a href="certificates.php" class="btn btn-secondary mt-3">Geriyə</a>

        </form>

    </div>
</div>

<?php include "footer.php"; ?>

<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>
</body>
</html>