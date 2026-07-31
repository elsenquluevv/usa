<?php
require 'auth.php';
require '../config/db.php';

if ($_POST) {
    $stmt = $db->prepare("
        INSERT INTO companies 
        (name, industry, size, description, website, badge)
        VALUES (?,?,?,?,?,?)
    ");

    $stmt->execute([
        $_POST['name'],
        $_POST['industry'],
        $_POST['size'],
        $_POST['description'],
        $_POST['website'],
        $_POST['badge']
    ]);
}
?>

<h2>Şirkət əlavə et</h2>

<form method="post">
    <input name="name" placeholder="Şirkət adı" required><br>
    <input name="industry" placeholder="Sektor"><br>

    <select name="size">
        <option value="kicik">Kiçik</option>
        <option value="orta">Orta</option>
        <option value="boyuk">Böyük</option>
    </select><br>

    <select name="badge">
        <option value="partner">Partnyor</option>
        <option value="active">Aktiv</option>
    </select><br>

    <input name="website" placeholder="Website"><br>
    <textarea name="description"></textarea><br>

    <button>Yadda saxla</button>
</form>
