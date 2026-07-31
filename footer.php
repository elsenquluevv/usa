<?php
require_once __DIR__ . "/config/db.php";

$phpmailerBaseFooter = __DIR__ . "/mail-test/PHPMailer/src";

if (
    file_exists($phpmailerBaseFooter . "/PHPMailer.php") &&
    file_exists($phpmailerBaseFooter . "/SMTP.php") &&
    file_exists($phpmailerBaseFooter . "/Exception.php")
) {
    require_once $phpmailerBaseFooter . "/PHPMailer.php";
    require_once $phpmailerBaseFooter . "/SMTP.php";
    require_once $phpmailerBaseFooter . "/Exception.php";
}

$newsletter_success = "";
$newsletter_error = "";

function sendNewsletterMail($secure, $port, $to, $subject, $message) {
    if (!class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
        return false;
    }

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host       = "smtp.dreamhost.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = "info@usainternationalexperts.com";
        $mail->Password   = getenv("SMTP_PASSWORD") ?: "Elsen2006elik";
        $mail->SMTPSecure = $secure;
        $mail->Port       = $port;
        $mail->CharSet    = "UTF-8";

        $mail->setFrom("info@usainternationalexperts.com", "USA International Experts Advancement");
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

function getSubscriptionEmailTemplate() {
    $iconUrl = "https://cdn-icons-png.flaticon.com/512/4630/4630926.png";

    return '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Thank you for subscribing</title>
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
                                    alt="Thank you for subscribing" 
                                    width="150" 
                                    height="150"
                                    style="display:block; width:150px; height:150px; margin:0 auto 22px; border:0; outline:none; text-decoration:none;"
                                >

                                <h1 style="margin:0 0 18px; padding:0; color:#444444; font-size:24px; line-height:1.35; font-weight:400;">
                                    Thank you for subscribing!
                                </h1>

                                <p style="margin:0 auto; padding:0; max-width:460px; color:#444444; font-size:17px; line-height:1.55; font-weight:400;">
                                    Twice a month, you will receive a digest with the most widely discussed news from us.
                                </p>

                            </td>
                        </tr>
                    </table>

                    <table width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px;">
                        <tr>
                            <td align="left" style="padding:30px 50px 0; color:#808080; font-size:14px; line-height:1.5;">
                                <p style="margin:0 0 13px; padding:0;">
                                    This is an automated email. If you did not consent to this email, simply delete it 
                                    or click <a href="https://usainternationalexperts.com" style="color:#1a73e8; text-decoration:none;">unsubscribe</a>.
                                </p>

                                <p style="margin:0; padding:0;">
                                    If you have any questions, contact us at 
                                    <a href="mailto:info@usainternationalexperts.com" style="color:#1a73e8; text-decoration:none;">info@usainternationalexperts.com</a>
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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["newsletter_submit"])) {
    $email = trim($_POST["newsletter_email"] ?? "");

    if ($email === "") {
        $newsletter_error = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $newsletter_error = "Please enter a valid email address.";
    } else {
        try {
            $check = $pdo->prepare("SELECT id FROM newsletter_subscribers WHERE email = :email LIMIT 1");
            $check->execute([
                ":email" => $email
            ]);

            if ($check->fetch()) {
                $newsletter_error = "This email is already subscribed.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:email)");
                $stmt->execute([
                    ":email" => $email
                ]);

                $mailSubject = "Thank you for subscribing!";
                $mailMessage = getSubscriptionEmailTemplate();

                $mailSent = sendNewsletterMail("ssl", 465, $email, $mailSubject, $mailMessage);

                if (!$mailSent) {
                    $mailSent = sendNewsletterMail("tls", 587, $email, $mailSubject, $mailMessage);
                }

                if ($mailSent) {
                    $newsletter_success = "You have successfully subscribed.";
                } else {
                    $newsletter_success = "You have successfully subscribed, but email could not be sent.";
                }
            }
        } catch (PDOException $e) {
            $newsletter_error = "Something went wrong. Please try again.";
        }
    }
}
?>

<footer class="uiex-footer">
    <div class="uiex-footer-glow"></div>
    <div class="uiex-footer-pattern"></div>

    <div class="uiex-footer-newsletter-wrap">
        <div class="newsletter-card">
            <form method="POST" action="" class="newsletter-form">
                <div class="newsletter-text">
                    <h3>
                        If you want to get information about us and our programs, subscribe to us
                    </h3>

                    <p>
                        Stay up to date with the latest educational projects and services.
                    </p>
                </div>

                <div class="newsletter-right">
                    <div class="newsletter-input-group">
                        <input 
                            type="email" 
                            name="newsletter_email"
                            placeholder="Email address" 
                            required
                        >

                        <button type="submit" name="newsletter_submit" class="join-btn">
                            Join
                        </button>
                    </div>

                    <?php if (!empty($newsletter_success)): ?>
                        <div class="newsletter-alert newsletter-success">
                            <?php echo htmlspecialchars($newsletter_success); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($newsletter_error)): ?>
                        <div class="newsletter-alert newsletter-error">
                            <?php echo htmlspecialchars($newsletter_error); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="footer-grid-container">
        <div class="footer-column">
            <a href="/index.php" class="footer-logo-link">
                <img 
                    src="/images/sitelogo.png"
                    alt="Site Logo"
                    loading="eager"
                    onerror="this.onerror=null;this.src='/images/default-logo.png';"
                >
            </a>

            <p class="footer-about">
                Developing future-ready educational programs with precision and expertise. Join over 100 successful businesses.
            </p>

            <div class="footer-socials">
                <a href="https://www.instagram.com/ukgcc.official/" class="social-box">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>

        <div class="footer-column">
            <h4 class="column-title">Explore Us</h4>
            <ul class="footer-list">
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Service Solutions</a></li>
                <li><a href="contact.php">Connect Us</a></li>
                <li><a href="certificate.php">Certificates ID</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4 class="column-title">Services</h4>
            <ul class="footer-list">
                <li><a href="#">International expert title</a></li>
                <li><a href="#">Consulting for International Approaches</a></li>
                <li><a href="#">Company image according to American standards</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4 class="column-title">Headquarters</h4>

            <div class="info-item">
                <span class="info-icon"><i class="fas fa-map-marker-alt"></i></span>
                <p>30 N Gould St Ste N Sheridan, WY 82801</p>
            </div>

            <div class="info-item">
                <span class="info-icon"><i class="fas fa-envelope"></i></span>
                <p>info@usainternationalexperts.com</p>
            </div>

            <div class="info-item">
                <span class="info-icon"><i class="fas fa-phone-alt"></i></span>
                <p>+1(307)357-1079</p>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>
                &copy; 2026 USA INTERNATIONAL EXPERTS ADVANCEMENT. All rights reserved.
            </p>

            <div>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>

    <style>
        .uiex-footer,
        .uiex-footer * {
            box-sizing: border-box;
        }

        .uiex-footer {
            background-color: #05070a;
            color: #ffffff;
            padding: 0;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(255,255,255,0.03);
            width: 100%;
            display: block;
            clear: both;
            z-index: 20;
        }

        .uiex-footer-glow {
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 102, 204, 0.15) 0%, transparent 70%);
            pointer-events: none;
            filter: blur(50px);
        }

        .uiex-footer-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
            opacity: 0.5;
        }

        .uiex-footer-newsletter-wrap {
            padding: 80px 5% 40px;
            position: relative;
            z-index: 2;
        }

        .newsletter-card {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 32px;
            padding: 50px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .newsletter-form {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .newsletter-text {
            flex: 1;
            min-width: 300px;
        }

        .newsletter-text h3 {
            margin: 0 0 12px 0;
            font-size: clamp(22px, 4vw, 28px);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.8px;
            color: #fff;
        }

        .newsletter-text p {
            margin: 0;
            color: #86868b;
            font-size: 15px;
            font-weight: 400;
        }

        .newsletter-right {
            flex: 1;
            max-width: 500px;
            min-width: 280px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .newsletter-alert {
            width: 100%;
            padding: 13px 16px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.5;
        }

        .newsletter-success {
            background: rgba(46, 204, 113, 0.13);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.25);
        }

        .newsletter-error {
            background: rgba(255, 71, 87, 0.13);
            color: #ff4757;
            border: 1px solid rgba(255, 71, 87, 0.25);
        }

        .newsletter-input-group {
            width: 100%;
            display: flex;
            gap: 8px;
            background: rgba(255,255,255,0.05);
            padding: 8px;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.08);
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .newsletter-input-group:focus-within {
            background: rgba(255,255,255,0.08);
            border-color: rgba(0, 102, 204, 0.5);
            transform: translateY(-2px);
        }

        .newsletter-input-group input {
            flex: 1;
            background: transparent;
            border: none;
            padding: 15px 20px;
            color: white;
            outline: none;
            font-size: 14px;
            font-family: inherit;
            min-width: 0;
        }

        .newsletter-input-group input::placeholder {
            color: #86868b;
        }
        
        .join-btn {
            background: #0066cc;
            color: white;
            border: none;
            padding: 0 30px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
            font-family: inherit;
        }

        .join-btn:hover {
            background: #0077ed;
            transform: scale(1.02);
        }

        .footer-grid-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 5% 100px;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
            gap: 60px;
            position: relative;
            z-index: 2;
        }

        .footer-column {
            text-align: left;
        }

        .footer-logo-link {
            display: inline-block;
            margin-bottom: 30px;
        }

        .footer-logo-link img {
            max-height: 85px;
            width: auto;
            display: block;
        }

        .footer-about {
            color: #86868b;
            line-height: 1.8;
            font-size: 15px;
            margin: 0 0 30px;
            font-weight: 400;
        }

        .footer-socials {
            display: flex;
            gap: 15px;
        }
        
        .column-title {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #0066cc;
            margin: 0 0 30px;
        }

        .footer-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-list li {
            margin-bottom: 15px;
        }

        .footer-list a {
            color: #86868b;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-block;
        }

        .footer-list a:hover {
            color: #ffffff;
            transform: translateX(4px);
        }

        .social-box {
            width: 44px;
            height: 44px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #fff;
            text-decoration: none;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .social-box:hover {
            background: #ffffff;
            color: #000;
            transform: translateY(-5px);
            border-color: #fff;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .info-icon {
            width: 36px;
            height: 36px;
            background: rgba(0, 102, 204, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0066cc;
            font-size: 14px;
            flex-shrink: 0;
            border: 1px solid rgba(0, 102, 204, 0.1);
        }

        .info-item p {
            margin: 0;
            font-size: 14px;
            color: #86868b;
            line-height: 1.5;
            font-weight: 400;
        }

        .footer-bottom {
            background: rgba(0,0,0,0.5);
            padding: 30px 5%;
            border-top: 1px solid rgba(255,255,255,0.03);
            position: relative;
            z-index: 2;
        }

        .footer-bottom-inner {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-bottom p {
            font-size: 13px;
            color: #424245;
            margin: 0;
            font-weight: 500;
        }

        .footer-bottom div {
            display: flex;
            gap: 25px;
        }

        .footer-bottom a {
            color: #424245;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .footer-bottom a:hover {
            color: #86868b;
        }

        @media (max-width: 1024px) {
            .footer-grid-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 50px;
            }
        }

        @media (max-width: 768px) {
            .newsletter-form {
                align-items: stretch;
            }

            .newsletter-text {
                min-width: 100%;
            }

            .newsletter-right {
                max-width: 100%;
                width: 100%;
            }

            .footer-grid-container {
                grid-template-columns: 1fr;
                gap: 45px;
                padding-bottom: 60px;
            }

            .newsletter-card {
                padding: 40px 25px;
                border-radius: 24px;
            }

            .newsletter-input-group {
                max-width: 100%;
                width: 100%;
            }

            .join-btn {
                padding: 0 22px;
            }

            .column-title {
                margin-bottom: 20px;
            }

            .footer-column {
                border-bottom: 1px solid rgba(255,255,255,0.05);
                padding-bottom: 30px;
            }

            .footer-column:last-child {
                border-bottom: none;
            }

            .footer-bottom-inner {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .newsletter-input-group {
                flex-direction: column;
                padding: 10px;
            }

            .newsletter-input-group input {
                width: 100%;
                text-align: center;
            }

            .join-btn {
                width: 100%;
                padding: 14px 20px;
            }
        }
    </style>
</footer>