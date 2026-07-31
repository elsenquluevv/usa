<?php
session_start();
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

include '../db.php';

$id = $_GET['id'] ?? null;
if(!$id){
    die("Təlim tapılmadı!");
}

// Şəkil varsa silmək üçün əvvəlcə şəkil yolunu götürək
$stmt = $conn->prepare("SELECT image FROM programs WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$program = $result->fetch_assoc();
if($program && !empty($program['image']) && file_exists('../'.$program['image'])){
    unlink('../'.$program['image']); // Şəkili serverdən silirik
}

// Təlimi DB-dən sil
$stmt = $conn->prepare("DELETE FROM programs WHERE id=?");
$stmt->bind_param("i", $id);
if($stmt->execute()){
    header("Location: programes.php"); // silindikdən sonra siyahıya qaytarır
    exit;
} else {
    die("Silinmə zamanı xəta baş verdi!");
}
?>
