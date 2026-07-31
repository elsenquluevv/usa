<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

include "config/db.php";

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users
        (user_name,user_email,user_password_hash,user_active,user_deleted,user_registration_datetime)
        VALUES (?,?,?,1,0,NOW())
    ");

    if(!$stmt){
        die("Prepare xətası: ".$conn->error);
    }

    $stmt->bind_param("sss",$name,$email,$password);
    $stmt->execute();

    header("Location: users.php");
    exit;
}
?>

<h2>Yeni User əlavə et</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Ad" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Şifrə" required><br><br>
    <button name="save">Save</button>
</form>
