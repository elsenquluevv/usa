<?php
require_once 'config/db.php';

$success = "";
$error = "";

/* PHPMailer files */
$phpmailerBase = __DIR__ . "/mail-test/PHPMailer/src";

if (
    file_exists($phpmailerBase . "/PHPMailer.php") &&
    file_exists($phpmailerBase . "/SMTP.php") &&
    file_exists($phpmailerBase . "/Exception.php")
) {
    require_once $phpmailerBase . "/PHPMailer.php";
    require_once $phpmailerBase . "/SMTP.php";
    require_once $phpmailerBase . "/Exception.php";
}

function sendMail($secure, $port, $to, $subject, $message) {
    if (!class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
        return false;
    }

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host       = 'smtp.dreamhost.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@usainternationalexperts.com';
        $mail->Password   = getenv('SMTP_PASSWORD') ?: 'Elsen2006elik';
        $mail->SMTPSecure = $secure;
        $mail->Port       = $port;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('info@usainternationalexperts.com', 'USA International Experts Advancement');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message);

        $mail->send();
        return true;
    } catch (\Exception $e) {
        return false;
    }
}

function getContactAutoReplyTemplate($fullname, $email, $subject, $message) {
    $fullnameSafe = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
    $emailSafe = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $subjectSafe = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $messageSafe = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    return '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Message Received</title>
    </head>

    <body style="margin:0; padding:0; background:#ffffff; font-family:Inter, Arial, Helvetica, sans-serif; color:#111114;">
        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%; background:#ffffff; margin:0; padding:0;">
            <tr>
                <td align="center" style="padding:46px 14px 22px;">
                    <table width="640" cellpadding="0" cellspacing="0" border="0" style="width:640px; max-width:100%; border-collapse:separate; border-spacing:0;">
                        <tr>
                            <td align="center" style="padding:0 20px 28px;">
                                <h1 style="margin:0; padding:0; color:#111114; font-size:42px; line-height:1.05; letter-spacing:-2px; font-weight:800;">
                                    Contact <span style="font-family:Georgia, Times New Roman, serif; font-style:italic; font-weight:400;">&amp;</span> support
                                </h1>

                                <p style="margin:14px auto 0; padding:0; max-width:500px; color:#73737c; font-size:14px; line-height:1.65; font-weight:600;">
                                    Your message has been received successfully. Our friendly team will get back to you within 48 hours.
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td style="background:#f4f4f5; border:1px solid #e6e7eb; border-radius:24px; padding:28px;">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td align="center" style="padding:6px 0 26px;">
                                            <div style="width:76px; height:76px; border-radius:24px; background:#ffffff; border:2px solid #2563eb; color:#2563eb; font-size:34px; line-height:76px; font-weight:900; text-align:center;">
                                                ✓
                                            </div>

                                            <h2 style="margin:20px 0 0; padding:0; color:#111114; font-size:26px; line-height:1.25; letter-spacing:-0.8px; font-weight:850;">
                                                We received your message
                                            </h2>

                                            <p style="margin:10px auto 0; padding:0; max-width:440px; color:#73737c; font-size:14px; line-height:1.7; font-weight:600;">
                                                Thank you for contacting USA International Experts Advancement. Below is a copy of your submitted information.
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="background:#ffffff; border:1px solid #dfe0e4; border-radius:18px; padding:22px;">
                                            <p style="margin:0 0 7px; color:#222226; font-size:12px; line-height:1.2; font-weight:800;">Full name</p>
                                            <p style="margin:0; color:#111114; font-size:14px; line-height:1.55; font-weight:700;">' . $fullnameSafe . '</p>
                                        </td>
                                    </tr>

                                    <tr><td height="12" style="font-size:12px; line-height:12px;">&nbsp;</td></tr>

                                    <tr>
                                        <td style="background:#ffffff; border:1px solid #dfe0e4; border-radius:18px; padding:22px;">
                                            <p style="margin:0 0 7px; color:#222226; font-size:12px; line-height:1.2; font-weight:800;">Email</p>
                                            <p style="margin:0; color:#111114; font-size:14px; line-height:1.55; font-weight:700;">' . $emailSafe . '</p>
                                        </td>
                                    </tr>

                                    <tr><td height="12" style="font-size:12px; line-height:12px;">&nbsp;</td></tr>

                                    <tr>
                                        <td style="background:#ffffff; border:1px solid #dfe0e4; border-radius:18px; padding:22px;">
                                            <p style="margin:0 0 7px; color:#222226; font-size:12px; line-height:1.2; font-weight:800;">Subject</p>
                                            <p style="margin:0; color:#111114; font-size:14px; line-height:1.55; font-weight:700;">' . $subjectSafe . '</p>
                                        </td>
                                    </tr>

                                    <tr><td height="12" style="font-size:12px; line-height:12px;">&nbsp;</td></tr>

                                    <tr>
                                        <td style="background:#ffffff; border:1px solid #dfe0e4; border-radius:18px; padding:22px;">
                                            <p style="margin:0 0 7px; color:#222226; font-size:12px; line-height:1.2; font-weight:800;">Message</p>
                                            <p style="margin:0; color:#555560; font-size:14px; line-height:1.8; font-weight:600;">' . $messageSafe . '</p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td align="center" style="padding:26px 0 4px;">
                                            <a href="https://usainternationalexperts.com/contact.php" style="display:inline-block; background:#ffffff; color:#2563eb; border:2px solid #2563eb; text-decoration:none; font-size:13px; font-weight:900; padding:15px 34px; border-radius:999px;">
                                                Visit contact page →
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding:22px 16px 0;">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#05070a; border-radius:22px;">
                                    <tr>
                                        <td align="center" style="padding:28px 22px;">
                                            <p style="margin:0; color:#ffffff; font-size:15px; line-height:1.5; font-weight:800;">
                                                USA International Experts Advancement
                                            </p>

                                            <p style="margin:8px 0 0; color:#86868b; font-size:13px; line-height:1.7; font-weight:500;">
                                                This is an automated confirmation email. Please do not reply directly to this message.
                                            </p>

                                            <p style="margin:14px 0 0; color:#2563eb; font-size:13px; line-height:1.6; font-weight:800;">
                                                info@usainternationalexperts.com
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <tr>
                            <td align="center" style="padding:18px 10px 0;">
                                <p style="margin:0; color:#9696a0; font-size:12px; line-height:1.6; font-weight:500;">
                                    &copy; 2026 USA INTERNATIONAL EXPERTS ADVANCEMENT. All rights reserved.
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>';
}

if (isset($_POST['send_message'])) {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $subject  = trim($_POST['subject'] ?? '');
    $message  = trim($_POST['message'] ?? '');

    if ($fullname && $email && $subject && $message) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO contact_messages 
                    (fullname, email, subject, message, created_at) 
                    VALUES 
                    (:fullname, :email, :subject, :message, NOW())
                ");

                $stmt->execute([
                    ':fullname' => $fullname,
                    ':email'    => $email,
                    ':subject'  => $subject,
                    ':message'  => $message
                ]);

                $mailSubject = "We have received your message";
                $mailMessage = getContactAutoReplyTemplate($fullname, $email, $subject, $message);

                $mailSent = sendMail("ssl", 465, $email, $mailSubject, $mailMessage);

                if (!$mailSent) {
                    $mailSent = sendMail("tls", 587, $email, $mailSubject, $mailMessage);
                }

                $success = "Your message has been sent successfully!";
            } catch (PDOException $e) {
                $error = "An error occurred. Please try again later.";
            }
        }
    } else {
        $error = "Please fill out all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Contact USA International Experts Advancement for support, certifications, training programs and professional inquiries.">

    <title>Contact & Support | USA International Experts</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #uiexContactClean,
        #uiexContactClean * {
            box-sizing: border-box;
        }

        #uiexContactClean {
            --cc-bg: #ffffff;
            --cc-soft: #f7f7f8;
            --cc-card: #f4f4f5;
            --cc-border: #e6e7eb;
            --cc-text: #111114;
            --cc-muted: #73737c;
            --cc-muted-2: #9696a0;
            --cc-primary: #2563eb;
            --cc-primary-2: #1d4ed8;
            --cc-primary-soft: #eff6ff;
            --cc-success: #16a34a;
            --cc-error: #dc2626;

            width: 100%;
            background: #ffffff;
            color: var(--cc-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexContactClean a {
            color: inherit;
        }

        #uiexContactClean .cc-page-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexContactClean .cc-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexContactClean .cc-shape::before,
        #uiexContactClean .cc-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
        }

        #uiexContactClean .cc-shape::after {
            inset: 68px;
        }

        #uiexContactClean .cc-shape-left {
            top: 30px;
            left: -145px;
        }

        #uiexContactClean .cc-shape-right {
            top: 28px;
            right: -120px;
        }

        #uiexContactClean .cc-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexContactClean .cc-hero {
            padding: 88px 0 48px;
            text-align: center;
        }

        #uiexContactClean .cc-title {
            margin: 0;
            color: var(--cc-text);
            font-size: clamp(36px, 5vw, 54px);
            line-height: 1.02;
            letter-spacing: -2.8px;
            font-weight: 850;
        }

        #uiexContactClean .cc-title span {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: -2px;
        }

        #uiexContactClean .cc-subtitle {
            max-width: 580px;
            margin: 14px auto 0;
            color: var(--cc-muted);
            font-size: 15px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexContactClean .cc-content {
            display: grid;
            grid-template-columns: 480px 1fr;
            gap: 88px;
            align-items: start;
            padding: 26px 0 74px;
        }

        #uiexContactClean .cc-form-card {
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 20px;
            padding: 28px;
            box-shadow: none;
        }

        #uiexContactClean .cc-form-heading {
            margin: 0 0 22px;
            color: var(--cc-text);
            font-size: 17px;
            line-height: 1.3;
            letter-spacing: -0.3px;
            font-weight: 800;
        }

        #uiexContactClean .cc-field {
            margin-bottom: 17px;
        }

        #uiexContactClean .cc-label {
            display: block;
            margin: 0 0 7px;
            color: #222226;
            font-size: 12px;
            line-height: 1.2;
            font-weight: 750;
        }

        #uiexContactClean .cc-control {
            width: 100%;
            height: 44px;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 8px;
            outline: none;
            padding: 0 14px;
            color: var(--cc-text);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        #uiexContactClean .cc-control::placeholder {
            color: #a4a4ad;
            font-weight: 500;
        }

        #uiexContactClean .cc-control:focus {
            border-color: var(--cc-primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        #uiexContactClean textarea.cc-control {
            min-height: 126px;
            height: 126px;
            padding-top: 13px;
            resize: vertical;
            line-height: 1.55;
        }

        #uiexContactClean .cc-submit {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: all 0.2s ease-in;
            position: relative;
            overflow: hidden;
            z-index: 1;
            color: #090909;
            padding: 0.7em 1.7em;
            cursor: pointer;
            font-family: inherit;
            font-size: 18px;
            font-weight: 700;
            border-radius: 0.5em;
            background: #e8e8e8;
            border: 1px solid #e8e8e8;
            box-shadow: 6px 6px 12px #c5c5c5, -6px -6px 12px #ffffff;
        }

        #uiexContactClean .cc-submit svg {
            width: 18px;
            height: 18px;
            transition: transform 0.2s ease-in;
        }

        #uiexContactClean .cc-submit:active {
            color: #666;
            box-shadow: inset 4px 4px 12px #c5c5c5, inset -4px -4px 12px #ffffff;
        }

        #uiexContactClean .cc-submit::before {
            content: "";
            position: absolute;
            left: 50%;
            transform: translateX(-50%) scaleY(1) scaleX(1.25);
            top: 100%;
            width: 140%;
            height: 180%;
            background-color: rgba(0, 0, 0, 0.05);
            border-radius: 50%;
            display: block;
            transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
            z-index: -1;
        }

        #uiexContactClean .cc-submit::after {
            content: "";
            position: absolute;
            left: 55%;
            transform: translateX(-50%) scaleY(1) scaleX(1.45);
            top: 180%;
            width: 160%;
            height: 190%;
            background-color: #009087;
            border-radius: 50%;
            display: block;
            transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
            z-index: -1;
        }

        #uiexContactClean .cc-submit:hover {
            color: #ffffff;
            border: 1px solid #009087;
        }

        #uiexContactClean .cc-submit:hover::before {
            top: -35%;
            background-color: #009087;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        #uiexContactClean .cc-submit:hover::after {
            top: -45%;
            background-color: #009087;
            transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        #uiexContactClean .cc-submit:hover svg {
            transform: translateX(3px);
        }

        #uiexContactClean .cc-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 18px;
            padding: 14px 15px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 700;
        }

        #uiexContactClean .cc-alert svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        #uiexContactClean .cc-alert-success {
            background: #ecfdf3;
            color: #067647;
            border: 1px solid #abefc6;
        }

        #uiexContactClean .cc-alert-error {
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }

        #uiexContactClean .cc-info {
            padding-top: 24px;
        }

        #uiexContactClean .cc-info-block {
            padding: 0 0 24px;
            margin: 0 0 24px;
            border-bottom: 1px solid #e8e9ee;
        }

        #uiexContactClean .cc-info-block:last-child {
            margin-bottom: 0;
        }

        #uiexContactClean .cc-info-title {
            margin: 0 0 7px;
            color: var(--cc-text);
            font-size: 16px;
            line-height: 1.25;
            letter-spacing: -0.35px;
            font-weight: 850;
        }

        #uiexContactClean .cc-info-text {
            margin: 0 0 8px;
            color: var(--cc-muted);
            font-size: 13px;
            line-height: 1.55;
            font-weight: 600;
        }

        #uiexContactClean .cc-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #202024;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        #uiexContactClean button.cc-link {
            border: 0;
            background: transparent;
            padding: 0;
            cursor: pointer;
            font-family: inherit;
        }

        #uiexContactClean .cc-green-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #22c55e;
            display: inline-block;
        }

        #uiexContactClean .cc-online {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #15803d;
            font-size: 12px;
            font-weight: 800;
            margin-left: 4px;
            text-decoration: none;
        }

        #uiexContactClean .cc-location-row {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-top: 10px;
        }

        #uiexContactClean .cc-location-icon {
            width: 16px;
            color: #777782;
            line-height: 1.5;
            flex-shrink: 0;
        }

        #uiexContactClean .cc-location-icon svg {
            width: 15px;
            height: 15px;
        }

        #uiexContactClean .cc-address {
            display: inline-block;
            color: #202024;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        #uiexContactClean .cc-map-section {
            padding: 0 0 96px;
            position: relative;
            z-index: 2;
        }

        #uiexContactClean .cc-map-card {
            width: 100%;
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.045);
            border-radius: 24px;
            padding: 18px;
            overflow: hidden;
        }

        #uiexContactClean .cc-map-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 8px 6px 18px;
        }

        #uiexContactClean .cc-map-title {
            margin: 0;
            color: var(--cc-text);
            font-size: 18px;
            line-height: 1.25;
            letter-spacing: -0.4px;
            font-weight: 850;
        }

        #uiexContactClean .cc-map-text {
            margin: 5px 0 0;
            color: var(--cc-muted);
            font-size: 13px;
            line-height: 1.55;
            font-weight: 600;
        }

        #uiexContactClean .cc-map-link {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #e1e2e7;
            color: #202024;
            font-size: 13px;
            font-weight: 850;
            text-decoration: none;
        }

        #uiexContactClean .cc-map-link svg {
            width: 14px;
            height: 14px;
        }

        #uiexContactClean .cc-map-frame {
            width: 100%;
            height: 390px;
            overflow: hidden;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #e1e2e7;
        }

        #uiexContactClean .cc-map-frame iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            filter: grayscale(100%) contrast(95%) brightness(103%);
        }

        #uiexLiveChatWidget,
        #uiexLiveChatWidget * {
            box-sizing: border-box;
            font-family: "Inter", Arial, sans-serif;
        }

        #uiexLiveChatWidget {
            --lc-primary: #2563eb;
            --lc-primary-2: #1d4ed8;
            --lc-text: #111114;
            --lc-muted: #73737c;
            --lc-border: #e6e7eb;
            --lc-card: #f4f4f5;
            --lc-success: #22c55e;
        }

        #uiexLiveChatWidget .lc-box {
            position: fixed;
            right: 24px;
            bottom: 104px;
            width: 390px;
            max-width: calc(100vw - 32px);
            background: #ffffff;
            border: 1px solid rgba(17, 17, 20, 0.08);
            border-radius: 28px;
            box-shadow:
                0 34px 90px rgba(15, 23, 42, 0.20),
                0 0 0 1px rgba(255,255,255,0.8);
            z-index: 99999;
            overflow: hidden;
            display: none;
        }

        #uiexLiveChatWidget .lc-box.active {
            display: block;
            animation: lcOpen .24s ease both;
        }

        @keyframes lcOpen {
            from {
                opacity: 0;
                transform: translateY(14px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        #uiexLiveChatWidget .lc-header {
            position: relative;
            padding: 22px;
            background:
                radial-gradient(circle at 12% 0%, rgba(37, 99, 235, 0.16), transparent 34%),
                linear-gradient(180deg, #ffffff 0%, #f7f7f8 100%);
            border-bottom: 1px solid var(--lc-border);
            overflow: hidden;
        }

        #uiexLiveChatWidget .lc-header::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 120px;
            right: -82px;
            top: -50px;
            border: 1px solid rgba(17, 17, 20, 0.045);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexLiveChatWidget .lc-header-main {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
        }

        #uiexLiveChatWidget .lc-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        #uiexLiveChatWidget .lc-avatar {
            width: 48px;
            height: 48px;
            border-radius: 18px;
            background: #ffffff;
            border: 2px solid var(--lc-primary);
            color: var(--lc-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.10);
            flex-shrink: 0;
        }

        #uiexLiveChatWidget .lc-avatar svg {
            width: 22px;
            height: 22px;
        }

        #uiexLiveChatWidget .lc-title-wrap h4 {
            margin: 0;
            color: var(--lc-text);
            font-size: 17px;
            line-height: 1.18;
            letter-spacing: -0.4px;
            font-weight: 900;
        }

        #uiexLiveChatWidget .lc-title-wrap p {
            margin: 6px 0 0;
            color: var(--lc-muted);
            font-size: 12px;
            line-height: 1.45;
            font-weight: 700;
        }

        #uiexLiveChatWidget .lc-close {
            width: 36px;
            height: 36px;
            border: 1px solid #e1e2e7;
            border-radius: 999px;
            background: #ffffff;
            color: #202024;
            cursor: pointer;
            flex-shrink: 0;
            transition: .22s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #uiexLiveChatWidget .lc-close svg {
            width: 18px;
            height: 18px;
        }

        #uiexLiveChatWidget .lc-close:hover {
            background: #f4f4f5;
            transform: rotate(90deg);
        }

        #uiexLiveChatWidget .lc-body {
            padding: 22px;
            background: #ffffff;
        }

        #uiexLiveChatWidget .lc-soon-card {
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.06);
            border-radius: 24px;
            padding: 24px 20px;
            text-align: center;
        }

        #uiexLiveChatWidget .lc-soon-icon {
            width: 66px;
            height: 66px;
            border-radius: 22px;
            background: #ffffff;
            border: 2px solid var(--lc-primary);
            color: var(--lc-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.10);
        }

        #uiexLiveChatWidget .lc-soon-icon svg {
            width: 30px;
            height: 30px;
        }

        #uiexLiveChatWidget .lc-soon-card h3 {
            margin: 0;
            color: var(--lc-text);
            font-size: 22px;
            line-height: 1.15;
            letter-spacing: -0.8px;
            font-weight: 950;
        }

        #uiexLiveChatWidget .lc-soon-card p {
            margin: 12px auto 0;
            color: var(--lc-muted);
            font-size: 13px;
            line-height: 1.7;
            font-weight: 700;
            max-width: 290px;
        }

        #uiexLiveChatWidget .lc-soon-info {
            margin-top: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 14px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #e1e2e7;
            color: #202024;
            font-size: 12px;
            font-weight: 900;
        }

        #uiexLiveChatWidget .lc-soon-info span {
            width: 8px;
            height: 8px;
            background: #f59e0b;
            border-radius: 999px;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.12);
        }

        #uiexLiveChatWidget .lc-footer-note {
            padding: 0 22px 20px;
            color: #9696a0;
            font-size: 11px;
            line-height: 1.45;
            font-weight: 650;
            text-align: center;
            background: #ffffff;
        }

        @media (max-width: 1024px) {
            #uiexContactClean .cc-content {
                grid-template-columns: 1fr;
                gap: 42px;
                max-width: 680px;
                margin: 0 auto;
            }

            #uiexContactClean .cc-info {
                padding-top: 0;
            }
        }

        @media (max-width: 640px) {
            #uiexContactClean .cc-container {
                padding: 0 16px;
            }

            #uiexContactClean .cc-hero {
                padding: 62px 0 30px;
            }

            #uiexContactClean .cc-title {
                font-size: 38px;
                letter-spacing: -2px;
            }

            #uiexContactClean .cc-subtitle {
                font-size: 13px;
            }

            #uiexContactClean .cc-content {
                padding: 18px 0 58px;
                gap: 34px;
            }

            #uiexContactClean .cc-form-card {
                padding: 22px;
                border-radius: 18px;
            }

            #uiexContactClean .cc-submit {
                font-size: 16px;
            }

            #uiexContactClean .cc-map-section {
                padding-bottom: 70px;
            }

            #uiexContactClean .cc-map-card {
                padding: 14px;
                border-radius: 20px;
            }

            #uiexContactClean .cc-map-top {
                align-items: flex-start;
                flex-direction: column;
                padding: 6px 4px 16px;
            }

            #uiexContactClean .cc-map-link {
                width: 100%;
            }

            #uiexContactClean .cc-map-frame {
                height: 300px;
                border-radius: 16px;
            }

            #uiexLiveChatWidget .lc-box {
                right: 12px;
                bottom: 84px;
                width: calc(100vw - 24px);
                border-radius: 24px;
            }

            #uiexLiveChatWidget .lc-header {
                padding: 19px 18px;
            }

            #uiexLiveChatWidget .lc-avatar {
                width: 44px;
                height: 44px;
                border-radius: 16px;
            }

            #uiexLiveChatWidget .lc-title-wrap h4 {
                font-size: 16px;
            }

            #uiexLiveChatWidget .lc-body {
                padding: 18px;
            }

            #uiexLiveChatWidget .lc-soon-card {
                padding: 22px 16px;
            }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main id="uiexContactClean">
    <div class="cc-page-bg">
        <div class="cc-shape cc-shape-left"></div>
        <div class="cc-shape cc-shape-right"></div>
    </div>

    <section class="cc-hero">
        <div class="cc-container">
            <h1 class="cc-title">Contact <span>&amp;</span> support</h1>
            <p class="cc-subtitle">
                Have questions about certification, training programs, or professional support?
                Fill out the form and our friendly team can get back to you within 48 hours.
            </p>
        </div>
    </section>

    <section class="cc-main-section">
        <div class="cc-container">
            <div class="cc-content">

                <section class="cc-form-card">
                    <h2 class="cc-form-heading">Contact our support team</h2>

                    <?php if ($success): ?>
                        <div class="cc-alert cc-alert-success">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span><?= htmlspecialchars($success); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="cc-alert cc-alert-error">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 8V13" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/>
                                <path d="M12 17H12.01" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                <path d="M10.3 4.8L2.7 18C2.1 19 2.8 20.2 4 20.2H20C21.2 20.2 21.9 19 21.3 18L13.7 4.8C13.1 3.8 10.9 3.8 10.3 4.8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                            <span><?= htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="on">
                        <div class="cc-field">
                            <label class="cc-label" for="fullname">Full name *</label>
                            <input
                                type="text"
                                id="fullname"
                                name="fullname"
                                class="cc-control"
                                placeholder="Full name"
                                required
                            >
                        </div>

                        <div class="cc-field">
                            <label class="cc-label" for="email">Email *</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="cc-control"
                                placeholder="you@company.com"
                                required
                            >
                        </div>

                        <div class="cc-field">
                            <label class="cc-label" for="subject">Subject *</label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                class="cc-control"
                                placeholder="Support Request"
                                required
                            >
                        </div>

                        <div class="cc-field">
                            <label class="cc-label" for="message">Message *</label>
                            <textarea
                                id="message"
                                name="message"
                                class="cc-control"
                                placeholder="Leave us a message..."
                                required
                            ></textarea>
                        </div>

                        <button type="submit" name="send_message" class="cc-submit">
                            Send message
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12H19" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </form>
                </section>

                <aside class="cc-info">

                    <div class="cc-info-block">
                        <h3 class="cc-info-title">Chat to sales</h3>
                        <p class="cc-info-text">Interested in our programs? Speak to our friendly team.</p>
                        <a class="cc-link" href="mailto:info@usainternationalexperts.com">
                            info@usainternationalexperts.com
                        </a>
                    </div>

                    <div class="cc-info-block">
                        <h3 class="cc-info-title">Email support</h3>
                        <p class="cc-info-text">Email us and we’ll get back to you within 48 hours.</p>
                        <a class="cc-link" href="mailto:support@usainternationalexperts.com">
                            support@usainternationalexperts.com
                        </a>
                    </div>

                    <div class="cc-info-block">
                        <h3 class="cc-info-title">Chat support</h3>
                        <p class="cc-info-text">Live chat is currently being prepared for visitors.</p>

                        <button type="button" class="cc-link" id="openLiveChat">
                            Open live chat
                        </button>

                        <span class="cc-online">
                            <span class="cc-green-dot"></span>
                            Soon
                        </span>
                    </div>

                    <div class="cc-info-block">
                        <h3 class="cc-info-title">USA Office</h3>
                        <p class="cc-info-text">Visit our office Mon - Fri, 9:00 AM - 5:00 PM.</p>

                        <div class="cc-location-row">
                            <div class="cc-location-icon">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 21C12 21 19 14.6 19 8.8C19 5 15.9 2 12 2C8.1 2 5 5 5 8.8C5 14.6 12 21 12 21Z" stroke="currentColor" stroke-width="2"/>
                                    <path d="M12 11.3C13.4 11.3 14.5 10.2 14.5 8.8C14.5 7.4 13.4 6.3 12 6.3C10.6 6.3 9.5 7.4 9.5 8.8C9.5 10.2 10.6 11.3 12 11.3Z" stroke="currentColor" stroke-width="2"/>
                                </svg>
                            </div>

                            <a
                                class="cc-address"
                                href="https://www.google.com/maps/search/?api=1&query=30+N+Gould+St+Ste+R+Sheridan+WY+82801"
                                target="_blank"
                                rel="noopener"
                            >
                                30 N Gould St Ste R<br>
                                Sheridan, WY 82801, USA
                            </a>
                        </div>
                    </div>

                </aside>

            </div>
        </div>
    </section>

    <section class="cc-map-section">
        <div class="cc-container">
            <div class="cc-map-card">
                <div class="cc-map-top">
                    <div>
                        <h3 class="cc-map-title">Find us on map</h3>
                        <p class="cc-map-text">30 N Gould St Ste R, Sheridan, WY 82801, USA</p>
                    </div>

                    <a
                        class="cc-map-link"
                        href="https://www.google.com/maps/search/?api=1&query=30+N+Gould+St+Ste+R+Sheridan+WY+82801"
                        target="_blank"
                        rel="noopener"
                    >
                        Open map
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 17L17 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M9 7H17V15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>

                <div class="cc-map-frame">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2822.427387430398!2d-106.9582236!3d44.7965706!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5335fabc5a695555%3A0xad2930f3066a5e!2s30%20N%20Gould%20St%20%23%20R%2C%20Sheridan%2C%20WY%2082801%2C%20USA!5e0!3m2!1sen!2s!4v1700000000000"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
</main>

<div id="uiexLiveChatWidget">
    <button class="lc-floating-btn" id="lcFloatingBtn" type="button" aria-label="Open live chat">
        
    </button>

    <div class="lc-box" id="lcBox">
        <div class="lc-header">
            <div class="lc-header-main">
                <div class="lc-brand">
                    <div class="lc-avatar">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 12C4 7.6 7.6 4 12 4C16.4 4 20 7.6 20 12V15.5C20 16.9 18.9 18 17.5 18H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M6.5 13.5V11.5C6.5 10.7 7.2 10 8 10C8.8 10 9.5 10.7 9.5 11.5V13.5C9.5 14.3 8.8 15 8 15C7.2 15 6.5 14.3 6.5 13.5Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M14.5 13.5V11.5C14.5 10.7 15.2 10 16 10C16.8 10 17.5 10.7 17.5 11.5V13.5C17.5 14.3 16.8 15 16 15C15.2 15 14.5 14.3 14.5 13.5Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 20H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div class="lc-title-wrap">
                        <h4>Live Support</h4>
                        <p>USA International Experts Advancement</p>
                    </div>
                </div>

                <button type="button" class="lc-close" id="lcCloseBtn" aria-label="Close live chat">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 6L18 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="lc-body">
            <div class="lc-soon-card">
                <div class="lc-soon-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 7V12L15 14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M21 12C21 17 17 21 12 21C7 21 3 17 3 12C3 7 7 3 12 3C17 3 21 7 21 12Z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </div>

                <h3>Live chat coming soon</h3>

                <p>
                    Our live support system is being prepared. For now, please contact us by email or use the contact form.
                </p>

                <div class="lc-soon-info">
                    <span></span>
                    Available soon
                </div>
            </div>
        </div>

        <div class="lc-footer-note">
            You can still reach us at info@usainternationalexperts.com
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>

<script>
(function () {
    const box = document.getElementById('lcBox');
    const floatingBtn = document.getElementById('lcFloatingBtn');
    const openLiveChat = document.getElementById('openLiveChat');
    const closeBtn = document.getElementById('lcCloseBtn');

    if (!box || !floatingBtn || !closeBtn) {
        return;
    }

    function openBox() {
        box.classList.add('active');
    }

    function closeBox() {
        box.classList.remove('active');
    }

    floatingBtn.addEventListener('click', openBox);
    closeBtn.addEventListener('click', closeBox);

    if (openLiveChat) {
        openLiveChat.addEventListener('click', openBox);
    }
})();
</script>

</body>
</html>