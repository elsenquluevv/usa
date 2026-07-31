<?php
session_start();
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

require_once "config/db.php";

$id = intval($_GET['id'] ?? 0);
if (!$id) die("Məqalə tapılmadı!");

$stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if(!$post) die("Məqalə tapılmadı!");
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?> | NETMERGE GROUP</title>
    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://netmergegroup.az/images/favicon.png">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?php include "dashboard.php"; ?>

    <div class="content-wrapper p-4">

        <h3><?= htmlspecialchars($post['title']) ?></h3>
        <p><strong>Kateqoriya:</strong> <?= htmlspecialchars($post['category']) ?></p>
        <p><strong>Tarix:</strong> <?= $post['publish_date'] ?></p>
        <p><strong>Oxuma müddəti:</strong> <?= $post['read_time'] ?> dəq</p>
        <hr>
        <?php if($post['image_url']): ?>
            <img src="<?= $post['image_url'] ?>" alt="Şəkil" class="img-fluid mb-3">
        <?php endif; ?>
        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

        <a href="blog.php" class="btn btn-secondary mt-3">Geriyə</a>

    </div>

</div>
<?php include "footer.php"; ?>
<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/dist/js/adminlte.min.js"></script>
</body>
</html>
