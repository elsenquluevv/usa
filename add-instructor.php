<?php
include 'config.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $code = trim($_POST['code']);
    $name = trim($_POST['name']);
    $specialty = trim($_POST['specialty']);
    $image = trim($_POST['image']);
    $slug = trim($_POST['slug']);

    if ($code && $name && $specialty) {

        $stmt = $pdo->prepare("INSERT INTO instructors 
            (instructor_code, full_name, specialty, profile_image, profile_slug) 
            VALUES (?, ?, ?, ?, ?)");

        try {
            $stmt->execute([$code, $name, $specialty, $image, $slug]);
            $success = "Instructor successfully added!";
        } catch (PDOException $e) {
            $error = "Error: Instructor code already exists!";
        }

    } else {
        $error = "Please fill required fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Instructor (TEST)</title>
    <style>
        body { font-family: Arial; padding:40px; background:#f4f4f4; }
        form { background:white; padding:30px; max-width:500px; border-radius:10px; }
        input { width:100%; padding:10px; margin-bottom:15px; }
        button { padding:10px 20px; background:#0A1128; color:white; border:none; cursor:pointer; }
        .success { color:green; margin-bottom:15px; }
        .error { color:red; margin-bottom:15px; }
    </style>
</head>
<body>

<h2>Add Instructor (Test Mode)</h2>

<?php if($success): ?>
<p class="success"><?= $success ?></p>
<?php endif; ?>

<?php if($error): ?>
<p class="error"><?= $error ?></p>
<?php endif; ?>

<form method="POST">

    <label>Instructor Code *</label>
    <input type="text" name="code" placeholder="USA-103" required>

    <label>Full Name *</label>
    <input type="text" name="name" placeholder="Dr. John Smith" required>

    <label>Specialty *</label>
    <input type="text" name="specialty" placeholder="Business Management" required>

    <label>Profile Image URL</label>
    <input type="text" name="image" placeholder="uploads/john.jpg">

    <label>Profile Slug</label>
    <input type="text" name="slug" placeholder="dr-john-smith">

    <button type="submit">Add Instructor</button>

</form>

</body>
</html>