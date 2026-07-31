<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once("config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['user_name'] ?? '');
    $email    = trim($_POST['user_email'] ?? '');
    $password = $_POST['user_password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $message = "Bütün xanalar doldurulmalıdır!";
    } else {

        // Email yoxla
        $check = $pdo->prepare("SELECT id FROM users WHERE user_email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "Bu email artıq mövcuddur!";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (user_name, user_email, user_password_hash) VALUES (?, ?, ?)");

            if ($stmt->execute([$username, $email, $password_hash])) {
                $message = "Admin uğurla yaradıldı ✅";
            } else {
                $message = "Xəta baş verdi!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Admin Yarat</title>
</head>
<body>

<h2>Admin Yarat</h2>

<?php if (!empty($message)) : ?>
    <p style="color:red;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="user_name" placeholder="İstifadəçi adı"><br><br>
    <input type="email" name="user_email" placeholder="Email"><br><br>
    <input type="password" name="user_password" placeholder="Şifrə"><br><br>
    <button type="submit">Yarat</button>
</form>

</body>
</html>