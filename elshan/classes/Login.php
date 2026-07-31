<?php

class Login
{
    private $db;
    public $errors = array();
    public $messages = array();

    public function __construct($pdo)
    {
        session_start();
        $this->db = $pdo;

        if (isset($_GET["logout"])) {
            $this->doLogout();
        } elseif (isset($_POST["login"])) {
            $this->dologinWithPostData();
        }
    }

    private function dologinWithPostData()
    {
        if (empty($_POST['user_name'])) {
            $this->errors[] = "Username boş ola bilməz.";
        } elseif (empty($_POST['user_password'])) {
            $this->errors[] = "Password boş ola bilməz.";
        } else {

            $user_name = trim($_POST['user_name']);

            $stmt = $this->db->prepare("
                SELECT user_name, user_email, user_password_hash, status
                FROM users
                WHERE user_name = ? OR user_email = ?
                LIMIT 1
            ");

            $stmt->execute([$user_name, $user_name]);
            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if ($user) {

                if ($user->status !== 'active') {
                    $this->errors[] = "Bu hesab deaktiv edilib.";
                    return;
                }

                if (password_verify($_POST['user_password'], $user->user_password_hash)) {

                    $_SESSION['user_name'] = $user->user_name;
                    $_SESSION['user_email'] = $user->user_email;
                    $_SESSION['user_login_status'] = 1;

                    header("Location: dashboard_home.php");
                    exit();

                } else {
                    $this->errors[] = "Səhv parol.";
                }

            } else {
                $this->errors[] = "İstifadəçi tapılmadı.";
            }
        }
    }

    public function doLogout()
    {
        $_SESSION = array();
        session_destroy();
        header("Location: index.php");
        exit();
    }

    public function isUserLoggedIn()
    {
        return (isset($_SESSION['user_login_status']) && $_SESSION['user_login_status'] == 1);
    }
}