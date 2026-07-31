<?php
/*
|--------------------------------------------------------------------------
| Feedback Thank You Email
|--------------------------------------------------------------------------
| Place this file in the same folder as feedback.php:
| /feedback_thank_you_email.php
|--------------------------------------------------------------------------
*/

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function loadFeedbackThankYouMailer(): bool
{
    if (class_exists(PHPMailer::class)) {
        return true;
    }

    $autoloadFiles = [
        __DIR__ . '/vendor/autoload.php',
        __DIR__ . '/PHPMailer/vendor/autoload.php',
        __DIR__ . '/mail-test/vendor/autoload.php'
    ];

    foreach ($autoloadFiles as $autoloadFile) {
        if (file_exists($autoloadFile)) {
            require_once $autoloadFile;

            if (class_exists(PHPMailer::class)) {
                return true;
            }
        }
    }

    $manualPaths = [
        __DIR__ . '/PHPMailer/src',
        __DIR__ . '/phpmailer/src',
        __DIR__ . '/mail-test/PHPMailer/src'
    ];

    foreach ($manualPaths as $basePath) {
        $exceptionFile = $basePath . '/Exception.php';
        $phpmailerFile = $basePath . '/PHPMailer.php';
        $smtpFile      = $basePath . '/SMTP.php';

        if (
            file_exists($exceptionFile) &&
            file_exists($phpmailerFile) &&
            file_exists($smtpFile)
        ) {
            require_once $exceptionFile;
            require_once $phpmailerFile;
            require_once $smtpFile;

            return class_exists(PHPMailer::class);
        }
    }

    return false;
}

function getFeedbackThankYouSmtpConfig(): array
{
    return [
        'host'       => 'smtp.dreamhost.com',
        'username'   => 'info@usainternationalexperts.com',

        /*
        |--------------------------------------------------------------------------
        | SMTP Password
        |--------------------------------------------------------------------------
        | Recommended: save your password as SMTP_PASSWORD on the server.
        | If you do not use environment variables, replace the placeholder below.
        |--------------------------------------------------------------------------
        */
        'password'   => getenv('SMTP_PASSWORD') ?: 'Elsen2006elik',

        'port'       => 465,
        'encryption' => PHPMailer::ENCRYPTION_SMTPS,

        'from_email' => 'info@usainternationalexperts.com',
        'from_name'  => 'USA International Experts Advancement'
    ];
}

function getFeedbackThankYouEmailSubject(): string
{
    return 'Your Feedback Has Been Received';
}

function getFeedbackThankYouEmailHtml(string $fullName): string
{
    $safeFullName = htmlspecialchars(trim($fullName), ENT_QUOTES, 'UTF-8');

    $iconUrl = 'https://cdn-icons-png.flaticon.com/512/4630/4630926.png';
    $siteUrl = 'https://usainternationalexperts.com';
    $emailAddress = 'info@usainternationalexperts.com';

    return '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Your Feedback Has Been Received</title>
    </head>

    <body style="margin:0; padding:0; background:#eef3fb; font-family:Arial, Helvetica, sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; background:#eef3fb; margin:0; padding:0;">
            <tr>
                <td align="center" style="padding:55px 15px 35px;">

                    <table width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; background:#ffffff; border-radius:18px;">
                        <tr>
                            <td align="center" style="padding:48px 35px 52px;">

                                <img
                                    src="' . $iconUrl . '"
                                    alt="Feedback received"
                                    width="150"
                                    height="150"
                                    style="display:block; width:150px; height:150px; margin:0 auto 22px; border:0; outline:none; text-decoration:none;"
                                >

                                <h1 style="margin:0 0 18px; padding:0; color:#444444; font-size:24px; line-height:1.35; font-weight:400;">
                                    Thank you, ' . $safeFullName . '!
                                </h1>

                                <p style="margin:0 auto 18px; padding:0; max-width:460px; color:#444444; font-size:17px; line-height:1.55; font-weight:400;">
                                    Your feedback has been successfully submitted.
                                </p>

                                <p style="margin:0 auto; padding:0; max-width:460px; color:#444444; font-size:17px; line-height:1.55; font-weight:400;">
                                    Thank you for sharing your valuable opinion with us. Your response will help us improve the quality of our training programs, trainer delivery, learning materials, and participant support experience.
                                </p>

                            </td>
                        </tr>
                    </table>

                    <table width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px;">
                        <tr>
                            <td align="left" style="padding:30px 50px 0; color:#808080; font-size:14px; line-height:1.5;">
                                <p style="margin:0 0 13px; padding:0;">
                                    This is an automated email. Your feedback has been recorded by USA International Experts Advancement.
                                </p>

                                <p style="margin:0 0 13px; padding:0;">
                                    If you have any questions, contact us at
                                    <a href="mailto:' . $emailAddress . '" style="color:#1a73e8; text-decoration:none;">' . $emailAddress . '</a>
                                </p>

                                <p style="margin:0; padding:0;">
                                    Visit our website:
                                    <a href="' . $siteUrl . '" style="color:#1a73e8; text-decoration:none;">www.usainternationalexperts.com</a>
                                </p>
                            </td>
                        </tr>
                    </table>

                </td>
            </tr>
        </table>
    </body>
    </html>
    ';
}

function getFeedbackThankYouEmailText(string $fullName): string
{
    $fullName = trim($fullName);

    return "Dear {$fullName},\n\n"
        . "Your feedback has been successfully submitted.\n\n"
        . "Thank you for sharing your valuable opinion with us. Your response will help us improve the quality of our training programs, trainer delivery, learning materials, and participant support experience.\n\n"
        . "This is an automated email. Your feedback has been recorded by USA International Experts Advancement.\n\n"
        . "If you have any questions, contact us at info@usainternationalexperts.com.\n\n"
        . "Visit our website: www.usainternationalexperts.com\n\n"
        . "Sincerely,\n"
        . "USA INTERNATIONAL EXPERTS ADVANCEMENT";
}

function sendFeedbackThankYouEmailWithSettings(
    string $secure,
    int $port,
    string $recipientEmail,
    string $fullName,
    string $subject,
    string $htmlMessage,
    string $textMessage,
    array $config
): bool {
    if (!class_exists(PHPMailer::class)) {
        return false;
    }

    try {
        $mail = new PHPMailer(true);

        $mail->SMTPDebug = 0;
        $mail->isSMTP();

        $mail->Host       = $config['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['username'];
        $mail->Password   = $config['password'];
        $mail->SMTPSecure = $secure;
        $mail->Port       = $port;

        $mail->CharSet    = 'UTF-8';
        $mail->Encoding   = 'base64';

        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($recipientEmail, $fullName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlMessage;
        $mail->AltBody = $textMessage;

        $mail->send();

        return true;

    } catch (Throwable $exception) {
        error_log('Feedback thank you email send error: ' . $exception->getMessage());
        return false;
    }
}

function sendFeedbackThankYouEmail(string $recipientEmail, string $fullName): bool
{
    if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
        error_log('Feedback thank you email not sent: invalid recipient email.');
        return false;
    }

    if (!loadFeedbackThankYouMailer()) {
        error_log('Feedback thank you email not sent: PHPMailer could not be loaded.');
        return false;
    }

    $config = getFeedbackThankYouSmtpConfig();

    if (
        empty($config['password']) ||
        ($config['password'] ?? '') === 'BURAYA_EMAIL_SIFRENIZI_YAZIN'
    ) {
        error_log('Feedback thank you email not sent: SMTP password is not configured.');
        return false;
    }

    $subject = getFeedbackThankYouEmailSubject();
    $htmlMessage = getFeedbackThankYouEmailHtml($fullName);
    $textMessage = getFeedbackThankYouEmailText($fullName);

    $mailSent = sendFeedbackThankYouEmailWithSettings(
        PHPMailer::ENCRYPTION_SMTPS,
        465,
        $recipientEmail,
        $fullName,
        $subject,
        $htmlMessage,
        $textMessage,
        $config
    );

    if (!$mailSent) {
        $mailSent = sendFeedbackThankYouEmailWithSettings(
            PHPMailer::ENCRYPTION_STARTTLS,
            587,
            $recipientEmail,
            $fullName,
            $subject,
            $htmlMessage,
            $textMessage,
            $config
        );
    }

    return $mailSent;
}
?>