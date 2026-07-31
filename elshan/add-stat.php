<?php
require 'auth.php';
require '../config/db.php';

if ($_POST) {
    $stmt = $db->prepare("
        INSERT INTO stats (icon, number_text, label, sort_order)
        VALUES (?,?,?,?)
    ");

    $stmt->execute([
        $_POST['icon'],
        $_POST['number'],
        $_POST['label'],
        $_POST['order']
    ]);
}
?>

<form method="post">
    <input name="icon" placeholder="fas fa-building">
    <input name="number" placeholder="50+">
    <input name="label" placeholder="Tərəfdaş">
    <input name="order" type="number">
    <button>Əlavə et</button>
</form>
