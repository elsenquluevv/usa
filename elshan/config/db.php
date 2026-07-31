<?php
$host = "mysql.usainternationalexperts.com"; // doğru host
$dbname = "usaexperts";
$username = "usaexpertsuser";
$password = "3!L@A7Qx3E/j";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4", 
        $username, 
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_PERSISTENT => false
        ]
    );

    

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>