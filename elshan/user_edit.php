<?php
include "config/db.php ";

$id = intval($_GET['id']);

$user = $conn->query("SELECT * FROM users WHERE user_id=$id")->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['name'];
$email = $_POST['email'];
$active = $_POST['active'];

$stmt = $conn->prepare("
UPDATE users SET 
user_name=?,
user_email=?,
user_active=?
WHERE user_id=?
");

$stmt->bind_param("ssii",$name,$email,$active,$id);
$stmt->execute();

header("Location: users.php");
exit;
}
?>

<form method="POST">

<input type="text" name="name" value="<?= $user['user_name'] ?>"><br><br>

<input type="email" name="email" value="<?= $user['user_email'] ?>"><br><br>

<select name="active">
<option value="1" <?= $user['user_active']?'selected':'' ?>>Aktiv</option>
<option value="0" <?= !$user['user_active']?'selected':'' ?>>Passiv</option>
</select><br><br>

<button name="update">Update</button>

</form>
