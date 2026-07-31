<?php 
// Error reporting açıqdır
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();

// Database konfiqurasiyasını daxil et
require_once "config.php"; // config/db.php yox, sadəcə config.php olmalıdır

// Form POST olub olmadığını yoxla
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // PDO obyektinin olub olmadığını yoxla
    if (!isset($pdo)) {
        die("Database connection error (PDO not found).");
    }

    // Formdan gələn sertifikat ID-ni təmizlə
    $cert_id = isset($_POST['cert_id']) ? trim($_POST['cert_id']) : '';

    // Sertifikat ID boşdursa, error ilə yönləndir
    if ($cert_id === '') {
        header("Location: certificate-detail.php?error=empty");
        exit;
    }

    try {
        // Sertifikatın mövcudluğunu yoxla
        $stmt = $pdo->prepare("SELECT id FROM certificates WHERE certificate_id = :cert_id");
        $stmt->execute(['cert_id' => $cert_id]);

        if ($stmt->rowCount() > 0) {
            // Sertifikat tapıldı, yönləndir
            header("Location: certificate-detail.php?cert_id=" . urlencode($cert_id));
            exit;
        } else {
            // Tapılmadı
            header("Location: certificate-detail.php?error=notfound");
            exit;
        }

    } catch (PDOException $e) {
        die("SQL ERROR: " . $e->getMessage());
    }
}

ob_end_flush();
?>