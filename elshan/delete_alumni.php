<?php
session_start();
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "config/db.php";

// ID yoxla
$id = intval($_GET['id'] ?? 0);
if($id <= 0){
    die("Yanlış ID!");
}

// Mövcud məlumatları götür (şəkil və PDF fayllarını silmək üçün)
$stmt = $conn->prepare("SELECT image, cv_file FROM alumni WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$alumni = $result->fetch_assoc();

if($alumni){
    // Şəkil və PDF varsa serverdən sil
    if($alumni['image'] && file_exists($alumni['image'])){
        unlink($alumni['image']);
    }
    if($alumni['cv_file'] && file_exists($alumni['cv_file'])){
        unlink($alumni['cv_file']);
    }

    // Məlumatı bazadan sil
    $stmt = $conn->prepare("DELETE FROM alumni WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Geri alumni siyahısına yönləndir
header("Location: alumni.php");
exit;
?>
