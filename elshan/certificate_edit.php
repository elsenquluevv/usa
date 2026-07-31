<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: certificates.php");
    exit;
}

$id = intval($_GET['id']);

// Sertifikat məlumatını al
$stmt = $conn->prepare("SELECT * FROM certificates WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    exit("Sertifikat tapılmadı");
}

$data = $result->fetch_assoc();
$current_file = $data['file_path'];  // köhnə fayl

// REDAKTƏ FORMU GÖNDERİLİBSƏ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $certificate_id = $_POST['certificate_id'];
    $student_name = $_POST['student_name'];
    $course_name = $_POST['course_name'];
    $issue_date = $_POST['issue_date'];
    $status = $_POST['status'];
    $grade = $_POST['grade'];
    $instructor = $_POST['instructor'];

    // ============================
    //     FAYL YÜKLƏMƏ
    // ============================
    $file_path = $current_file;

    if (!empty($_FILES['certificate_file']['name'])) {

        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $new_file = time() . "_" . basename($_FILES['certificate_file']['name']);
        $target = $upload_dir . $new_file;

        $allowed = ['pdf','jpg','jpeg','png'];
        $ext = strtolower(pathinfo($new_file, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            die("❌ Yalnız PDF, JPG, JPEG və PNG icazəlidir!");
        }

        // Köhnə faylı sil
        if ($current_file && file_exists("uploads/" . $current_file)) {
            unlink("uploads/" . $current_file);
        }

        // Yeni faylı yüklə
        if (move_uploaded_file($_FILES['certificate_file']['tmp_name'], $target)) {
            $file_path = $new_file;
        }
    }

    // ===================================
    //   DATABASE-Ə YAZ
    // ===================================
    $stmt = $conn->prepare("
        UPDATE certificates
        SET certificate_id=?, student_name=?, course_name=?, issue_date=?, status=?, grade=?, instructor=?, file_path=?
        WHERE id=?
    ");

    $stmt->bind_param("ssssssssi",
        $certificate_id,
        $student_name,
        $course_name,
        $issue_date,
        $status,
        $grade,
        $instructor,
        $file_path,
        $id
    );

    $stmt->execute();

    header("Location: certificates.php?success=edited");
    exit;
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Redaktə Et</title>

    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php include "dashboard.php"; ?>

<div class="content-wrapper p-4">

    <h3>Sertifikatı Redaktə Et</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Sertifikat ID</label>
            <input type="text" name="certificate_id" class="form-control" 
                   value="<?= htmlspecialchars($data['certificate_id']) ?>" required>
        </div>

        <div class="form-group">
            <label>Tələbə adı</label>
            <input type="text" name="student_name" class="form-control"
                   value="<?= htmlspecialchars($data['student_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Kurs adı</label>
            <input type="text" name="course_name" class="form-control"
                   value="<?= htmlspecialchars($data['course_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Tarix</label>
            <input type="date" name="issue_date" class="form-control"
                   value="<?= $data['issue_date'] ?>" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option <?= ($data['status']=="Təsdiqlənib"?"selected":"") ?>>Təsdiqlənib</option>
                <option <?= ($data['status']=="Gözləmədə"?"selected":"") ?>>Gözləmədə</option>
            </select>
        </div>

        <div class="form-group">
            <label>Qiymət</label>
            <input type="text" name="grade" class="form-control"
                   value="<?= htmlspecialchars($data['grade']) ?>">
        </div>

        <div class="form-group">
            <label>Müəllim</label>
            <input type="text" name="instructor" class="form-control"
                   value="<?= htmlspecialchars($data['instructor']) ?>">
        </div>

        <div class="form-group">
            <label>Yeni Fayl (PDF/JPG/PNG)</label>
            <input type="file" name="certificate_file" class="form-control">

            <?php if ($data['file_path']): ?>
                <p class="mt-2">
                    Mövcud fayl:  
                    <a href="uploads/<?= $data['file_path'] ?>" target="_blank">📎 Aç</a>
                </p>
            <?php endif; ?>
        </div>

        <button class="btn btn-primary">Yenilə</button>
        <a href="certificates.php" class="btn btn-secondary">Geriyə</a>

    </form>

</div>
</div>
<?php include "footer.php"; ?>
</body>
</html>
