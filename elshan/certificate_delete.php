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

$stmt = $conn->prepare("DELETE FROM certificates WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: certificates.php?success=deleted");
exit;
