<?php
include "config/db.php ";

$id = intval($_GET['id']);

$conn->query("UPDATE users SET user_deleted=1 WHERE user_id=$id");

header("Location: users.php");
exit;
