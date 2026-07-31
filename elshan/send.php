<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: email_send_add.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Nəticəni form üzərində modal kimi göstərmək üçün geri qaytarır
|--------------------------------------------------------------------------
*/
function returnWithModal($type, $message, $fullName = '', $email = '') {
    $_SESSION['email_result_modal'] = [
        'type'    => $type,
        'message' => $message
    ];

    if ($type === 'danger') {
        $_SESSION['email_old_form'] = [
            'full_name' => $fullName,
            'email'     => $email
        ];
    } else {
        unset($_SESSION['email_old_form']);
    }

    header("Location: email_send_add.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Form məlumatları
|--------------------------------------------------------------------------
*/
$fullName = trim($_POST['full_name'] ?? '');
$email    = trim($_POST['email'] ?? '');

if ($fullName === '') {
    returnWithModal(
        'danger',
        'Zəhmət olmasa iştirakçının ad və soyadını daxil edin.',
        $fullName,
        $email
    );
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    returnWithModal(
        'danger',
        'Zəhmət olmasa düzgün email ünvanı daxil edin.',
        $fullName,
        $email
    );
}

/*
|--------------------------------------------------------------------------
| Database bağlantısı
|--------------------------------------------------------------------------
*/
$dbFile = __DIR__ . '/config/db.php';

if (!file_exists($dbFile)) {
    returnWithModal(
        'danger',
        'Database bağlantı faylı tapılmadı.',
        $fullName,
        $email
    );
}

require_once $dbFile;

if (!isset($pdo) || !($pdo instanceof PDO)) {
    returnWithModal(
        'danger',
        'Database bağlantısı düzgün qurulmayıb.',
        $fullName,
        $email
    );
}

/*
|--------------------------------------------------------------------------
| Email nəticəsini database-ə yazan funksiya
|--------------------------------------------------------------------------
*/
function saveEmailResult($pdo, $fullName, $email, $detail) {
    $insert = $pdo->prepare("
        INSERT INTO email_send (
            full_name,
            email,
            detail
        ) VALUES (
            :full_name,
            :email,
            :detail
        )
    ");

    return $insert->execute([
        ':full_name' => $fullName,
        ':email'     => $email,
        ':detail'    => $detail
    ]);
}

/*
|--------------------------------------------------------------------------
| Email mesaj faylı
|--------------------------------------------------------------------------
*/
$emailMessageFile = __DIR__ . '/email_message.php';

if (!file_exists($emailMessageFile)) {
    try {
        saveEmailResult($pdo, $fullName, $email, 'Failed');
    } catch (PDOException $exception) {
        // Xəta modalı yenə göstəriləcək.
    }

    returnWithModal(
        'danger',
        'Email mesaj faylı tapılmadı.',
        $fullName,
        $email
    );
}

require_once $emailMessageFile;

if (
    !function_exists('getFeedbackEmailSubject') ||
    !function_exists('getFeedbackEmailHtml') ||
    !function_exists('getFeedbackEmailText')
) {
    try {
        saveEmailResult($pdo, $fullName, $email, 'Failed');
    } catch (PDOException $exception) {
        // Xəta modalı yenə göstəriləcək.
    }

    returnWithModal(
        'danger',
        'Email şablonu düzgün qurulmayıb.',
        $fullName,
        $email
    );
}

/*
|--------------------------------------------------------------------------
| PHPMailer yolunun avtomatik tapılması
|--------------------------------------------------------------------------
| Bu iki qovluq variantını avtomatik yoxlayır:
|
| /elshan/PHPMailer/src/
| /PHPMailer/src/
|--------------------------------------------------------------------------
*/
$phpMailerPaths = [
    __DIR__ . '/PHPMailer/src/',
    __DIR__ . '/../PHPMailer/src/'
];

$phpMailerPath = null;

foreach ($phpMailerPaths as $path) {
    if (
        file_exists($path . 'Exception.php') &&
        file_exists($path . 'PHPMailer.php') &&
        file_exists($path . 'SMTP.php')
    ) {
        $phpMailerPath = $path;
        break;
    }
}

if ($phpMailerPath === null) {
    try {
        saveEmailResult($pdo, $fullName, $email, 'Failed');
    } catch (PDOException $exception) {
        // Xəta modalı yenə göstəriləcək.
    }

    returnWithModal(
        'danger',
        'PHPMailer faylları serverdə tapılmadı.',
        $fullName,
        $email
    );
}

require_once $phpMailerPath . 'Exception.php';
require_once $phpMailerPath . 'PHPMailer.php';
require_once $phpMailerPath . 'SMTP.php';

/*
|--------------------------------------------------------------------------
| Email göndərilməsi
|--------------------------------------------------------------------------
*/
$detail = 'Failed';
$modalType = 'danger';
$modalMessage = 'Email göndərilməsi zamanı xəta baş verdi.';

try {
    $mail = new PHPMailer(true);

    $mail->SMTPDebug = 0;
    $mail->isSMTP();

    $mail->Host       = 'smtp.dreamhost.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@usainternationalexperts.com';

    /*
     * Buraya işləyən real SMTP şifrənizi yazın.
     */
    $mail->Password   = 'Elsen2006elik';

    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';
    $mail->Encoding   = 'base64';

    $mail->setFrom(
        'info@usainternationalexperts.com',
        'USA International Experts'
    );

    $mail->addAddress($email, $fullName);

    $mail->addReplyTo(
        'info@usainternationalexperts.com',
        'USA International Experts'
    );

    $mail->isHTML(true);
    $mail->Subject = getFeedbackEmailSubject();
    $mail->Body    = getFeedbackEmailHtml($fullName);
    $mail->AltBody = getFeedbackEmailText($fullName);

    $mail->send();

    $detail = 'Successful';
    $modalType = 'success';
    $modalMessage = 'Feedback sorğusu iştirakçının email ünvanına uğurla göndərildi.';

} catch (PHPMailerException $exception) {
    $detail = 'Failed';
    $modalType = 'danger';
    $modalMessage = 'Email göndərilə bilmədi. SMTP məlumatlarını yoxlayın.';
}

/*
|--------------------------------------------------------------------------
| Nəticəni email_send cədvəlinə yazmaq
|--------------------------------------------------------------------------
*/
try {
    saveEmailResult($pdo, $fullName, $email, $detail);
} catch (PDOException $exception) {
    if ($detail === 'Successful') {
        $modalMessage = 'Email uğurla göndərildi, lakin nəticə bazada saxlanılmadı.';
    } else {
        $modalMessage = 'Email göndərilə bilmədi və nəticə bazada saxlanılmadı.';
    }
}

/*
|--------------------------------------------------------------------------
| Form səhifəsinə geri qaytarılır və modal orada açılır
|--------------------------------------------------------------------------
*/
returnWithModal(
    $modalType,
    $modalMessage,
    $fullName,
    $email
);
?>