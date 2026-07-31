<?php
session_start();

// Əgər login olmayıbsa — login səhifəsinə qaytar
if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

// Login olub — birbaşa dashboard-a yönləndir
header("Location: dashboard_home.php");
exit;
