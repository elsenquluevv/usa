<?php

function getFeedbackEmailSubject() {
    return "Feedback Request - USA International Experts Advancement Center";
}

function getFeedbackEmailHtml($fullName, $feedbackToken = '') {

    $safeFullName = htmlspecialchars(trim((string)$fullName), ENT_QUOTES, 'UTF-8');
    $feedbackToken = trim((string)$feedbackToken);

    /*
    |--------------------------------------------------------------------------
    | Link /feedback formasında olacaq
    |--------------------------------------------------------------------------
    | .htaccess-də aşağıdakı rewrite olmalıdır:
    | RewriteRule ^feedback/?$ feedback.php [L,QSA]
    |--------------------------------------------------------------------------
    */
    $feedbackUrl = 'https://usainternationalexperts.com/feedback';

    if ($feedbackToken !== '') {
        $feedbackUrl .= '?token=' . rawurlencode($feedbackToken);
    }

    $safeFeedbackUrl = htmlspecialchars($feedbackUrl, ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Request</title>

    <style>
        /* Premium, minimalist font ailəsi */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, p, h1, h2, h3 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        }

        @media only screen and (max-width: 620px) {
            body {
                padding: 16px 8px !important;
            }
            .email-card {
                width: 100% !important;
                border-radius: 20px !important;
            }
            .content-area {
                padding: 32px 20px !important;
            }
            .email-title {
                font-size: 24px !important;
            }
            .email-subtitle {
                font-size: 16px !important;
            }
            .question-box {
                padding: 14px 10px !important;
            }
            .question-card td {
                padding: 12px 8px !important;
            }
            .question-text {
                font-size: 13px !important;
            }
            .dark-banner {
                padding: 32px 20px !important;
            }
            .banner-title {
                font-size: 19px !important;
            }
        }
    </style>
</head>

<body style="margin:0; padding:50px 15px; background-color:#fcfdfe; -webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#fcfdfe; margin:0; padding:0; width:100%;">
        <tr>
            <td align="center" style="padding:0;">

                <!-- Zərif, ultra-modern, soft kölgəli əsas kart -->
                <table class="email-card" role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                       style="max-width:550px; background-color:#ffffff; margin:0 auto; border-radius:24px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03); overflow:hidden;">

                    <!-- Email-in lap başına qoyulan şəkil -->
                    <tr>
                        <td style="padding:0; margin:0; line-height:0;">
                            <img src="https://www.usainternationalexperts.com/images/photo6.png" 
                                 alt="USA International" 
                                 style="width:100%; max-width:550px; height:auto; display:block; border-top-left-radius:24px; border-top-right-radius:24px; border:0;" />
                        </td>
                    </tr>

                    <tr>
                        <td class="content-area" style="padding:40px 44px; text-align:left;">

                            <!-- Başlıq Hissəsi (Orijinal mətn və şəkildəki minimalist böyük font) -->
                            <h1 class="email-title" style="margin:0 0 4px 0; font-size:32px; line-height:1.2; font-weight:800; color:#000000; letter-spacing:-0.75px;">
                                 Dear {$safeFullName}
                            </h1>
                            
                            

                            <p style="margin:0 0 18px 0; font-size:13.5px; line-height:1.6; color:#444444;">
                                <strong>Greetings from USA INTERNATIONAL EXPERTS ADVANCEMENT.</strong>
                            </p>

                            <p style="margin:0 0 18px 0; font-size:13.5px; line-height:1.6; color:#444444;">
                                First and foremost, we would like to express our sincere appreciation for choosing to benefit from the professional and globally oriented educational environment we provide.
                            </p>

                            <p style="margin:0 0 18px 0; font-size:13.5px; line-height:1.6; color:#444444;">
                                You are currently participating in the International HR Professional Development Training Program organized by HR ACADEMY, our official representative in Azerbaijan. We are pleased to have received positive feedback regarding your active participation and engagement throughout the sessions.
                            </p>

                            <p style="margin:0 0 18px 0; font-size:13.5px; line-height:1.6; color:#444444;">
                                As part of our ongoing commitment to maintaining high educational standards and continuously improving the participant experience, we would highly appreciate receiving your feedback on the program, including the quality of the sessions, the trainers’ delivery, and the support provided by the center.
                            </p>

                            <p style="margin:0 0 16px 0; font-size:14px; line-height:1.6; color:#000000;">
                                <strong>We kindly invite you to share your views on the following questions:</strong>
                            </p>

                            <!-- Suallar Konteyneri -->
                            <div class="question-box" style="margin: 0 0 32px 0; padding: 18px; background-color: #f6f8fa; border-radius: 16px;">
                                
                                <!-- Kart 1 -->
                                <table class="question-card" role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" 
                                       style="background-color: #ffffff; border-radius: 12px; border: 1px solid #eff2f5; margin-bottom: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.01);">
                                    <tr>
                                        <td style="padding: 14px 16px; width: 30px; vertical-align: middle;">
                                            <div style="width: 30px; height: 30px; background-color: #f0f4f8; border-radius: 50%; text-align: center; line-height: 30px;">
                                                <span style="font-size: 12px; font-weight: 600; color: #4b7bec;">1</span>
                                            </div>
                                        </td>
                                        <td class="question-text" style="padding: 14px 8px; font-size: 13px; font-weight: 500; color: #000000; text-align: left; vertical-align: middle; line-height: 1.5;">
                                            Are the lessons delivered in accordance with the approved syllabus?
                                        </td>
                                        <td style="padding: 14px 16px; width: 18px; text-align: right; vertical-align: middle;">
                                            <div style="width: 18px; height: 18px; border: 1px solid #111111; border-radius: 50%; text-align: center; line-height: 16px; display: inline-block;">
                                                <span style="font-size: 10px; font-weight: bold; color: #000000; position: relative; top: -1px;">&rarr;</span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Kart 2 -->
                                <table class="question-card" role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" 
                                       style="background-color: #ffffff; border-radius: 12px; border: 1px solid #eff2f5; margin-bottom: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.01);">
                                    <tr>
                                        <td style="padding: 14px 16px; width: 30px; vertical-align: middle;">
                                            <div style="width: 30px; height: 30px; background-color: #f0f4f8; border-radius: 50%; text-align: center; line-height: 30px;">
                                                <span style="font-size: 12px; font-weight: 600; color: #4b7bec;">2</span>
                                            </div>
                                        </td>
                                        <td class="question-text" style="padding: 14px 8px; font-size: 13px; font-weight: 500; color: #000000; text-align: left; vertical-align: middle; line-height: 1.5;">
                                            Does the trainer explain the topics in a clear and understandable manner?
                                        </td>
                                        <td style="padding: 14px 16px; width: 18px; text-align: right; vertical-align: middle;">
                                            <div style="width: 18px; height: 18px; border: 1px solid #111111; border-radius: 50%; text-align: center; line-height: 16px; display: inline-block;">
                                                <span style="font-size: 10px; font-weight: bold; color: #000000; position: relative; top: -1px;">&rarr;</span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Kart 3 -->
                                <table class="question-card" role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" 
                                       style="background-color: #ffffff; border-radius: 12px; border: 1px solid #eff2f5; margin-bottom: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.01);">
                                    <tr>
                                        <td style="padding: 14px 16px; width: 30px; vertical-align: middle;">
                                            <div style="width: 30px; height: 30px; background-color: #f0f4f8; border-radius: 50%; text-align: center; line-height: 30px;">
                                                <span style="font-size: 12px; font-weight: 600; color: #4b7bec;">3</span>
                                            </div>
                                        </td>
                                        <td class="question-text" style="padding: 14px 8px; font-size: 13px; font-weight: 500; color: #000000; text-align: left; vertical-align: middle; line-height: 1.5;">
                                            Have you been provided with comprehensive information regarding the program?
                                        </td>
                                        <td style="padding: 14px 16px; width: 18px; text-align: right; vertical-align: middle;">
                                            <div style="width: 18px; height: 18px; border: 1px solid #111111; border-radius: 50%; text-align: center; line-height: 16px; display: inline-block;">
                                                <span style="font-size: 10px; font-weight: bold; color: #000000; position: relative; top: -1px;">&rarr;</span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Kart 4 -->
                                <table class="question-card" role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" 
                                       style="background-color: #ffffff; border-radius: 12px; border: 1px solid #eff2f5; margin-bottom: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.01);">
                                    <tr>
                                        <td style="padding: 14px 16px; width: 30px; vertical-align: middle;">
                                            <div style="width: 30px; height: 30px; background-color: #f0f4f8; border-radius: 50%; text-align: center; line-height: 30px;">
                                                <span style="font-size: 12px; font-weight: 600; color: #4b7bec;">4</span>
                                            </div>
                                        </td>
                                        <td class="question-text" style="padding: 14px 8px; font-size: 13px; font-weight: 500; color: #000000; text-align: left; vertical-align: middle; line-height: 1.5;">
                                            Are the relevant learning materials shared with you at the end of each session?
                                        </td>
                                        <td style="padding: 14px 16px; width: 18px; text-align: right; vertical-align: middle;">
                                            <div style="width: 18px; height: 18px; border: 1px solid #111111; border-radius: 50%; text-align: center; line-height: 16px; display: inline-block;">
                                                <span style="font-size: 10px; font-weight: bold; color: #000000; position: relative; top: -1px;">&rarr;</span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Kart 5 -->
                                <table class="question-card" role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" 
                                       style="background-color: #ffffff; border-radius: 12px; border: 1px solid #eff2f5; box-shadow: 0 1px 2px rgba(0,0,0,0.01);">
                                    <tr>
                                        <td style="padding: 14px 16px; width: 30px; vertical-align: middle;">
                                            <div style="width: 30px; height: 30px; background-color: #f0f4f8; border-radius: 50%; text-align: center; line-height: 30px;">
                                                <span style="font-size: 12px; font-weight: 600; color: #4b7bec;">5</span>
                                            </div>
                                        </td>
                                        <td class="question-text" style="padding: 14px 8px; font-size: 13px; font-weight: 500; color: #000000; text-align: left; vertical-align: middle; line-height: 1.5;">
                                            How would you evaluate the overall quality of the program and the support provided by the center?
                                        </td>
                                        <td style="padding: 14px 16px; width: 18px; text-align: right; vertical-align: middle;">
                                            <div style="width: 18px; height: 18px; border: 1px solid #111111; border-radius: 50%; text-align: center; line-height: 16px; display: inline-block;">
                                                <span style="font-size: 10px; font-weight: bold; color: #000000; position: relative; top: -1px;">&rarr;</span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>

                            </div>

                            <!-- Orijinal mətnin davamı -->
                            <p style="margin:0 0 18px 0; font-size:13.5px; line-height:1.6; color:#444444;">
                                Your feedback is extremely valuable to us and will contribute to the continued improvement of our international training programs and participant services.
                            </p>

                            <p style="margin:0 0 18px 0; font-size:13.5px; line-height:1.6; color:#444444;">
                                We kindly request that you respond to the questions above and share your overall impressions with us.
                            </p>

                            <p style="margin:0 0 28px 0; font-size:13.5px; line-height:1.6; color:#444444;">
                                We wish you every success in your professional development journey.
                            </p>

                            <!-- Zərif Gradient CTA Banner -->
                            <table class="dark-banner" role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                                   style="background: #000000 linear-gradient(145deg, #020205 0%, #0c183a 100%); border-radius: 20px; padding: 40px 32px; text-align: left; margin-bottom: 24px;">
                                <tr>
                                    <td>
                                        <h2 class="banner-title" style="margin: 0 0 24px 0; font-size: 24px; line-height: 1.35; font-weight: 600; color: #ffffff; letter-spacing: -0.5px;">
                                            Share your thoughts with us right now!
                                        </h2>

                                        <!-- Minimalist, tamamilə mətndən ibarət mavi buton -->
                                        <div>
                                            <a href="{$safeFeedbackUrl}" target="_blank" style="text-decoration: none; display: inline-block;">
                                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="background-color: #3b82f6; border-radius: 10px;">
                                                    <tr>
                                                        <td style="padding: 12px 24px; font-size: 13.5px; font-weight: 600; color: #ffffff; vertical-align: middle; letter-spacing: -0.1px;">
                                                            Share Your Feedback
                                                        </td>
                                                    </tr>
                                                </table>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Birdəfəlik doldurma qeydi -->
                            <p style="margin:0 0 28px 0; font-size:11.5px; color:#888888; font-style:italic;">
                                * Please note: Your feedback can be submitted only once.
                            </p>

                            <p style="margin:0 0 28px 0; font-size:13px; line-height:1.5; color:#666666;">
                                Sincerely,<br>
                                <strong style="color:#000000; font-weight:600;">USA INTERNATIONAL EXPERTS ADVANCEMENT</strong>
                            </p>

                            <!-- Bölücü xətt -->
                            <div style="height:1px; background-color:#f0f0f0; margin-bottom:20px;"></div>

                            <!-- Alt Hissə / Footer -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td>
                                        <p style="margin:0 0 4px 0; font-size:12px; font-weight:700; color:#000000; letter-spacing:0.3px;">
                                            USA INTERNATIONAL EXPERTS ADVANCEMENT
                                        </p>
                                        <p style="margin:0; font-size:11.5px; line-height:1.5; color:#999999;">
                                            <a href="mailto:info@usainternationalexperts.com" style="color:#3b82f6; text-decoration:none; font-weight:500;">
                                                info@usainternationalexperts.com
                                            </a>
                                            &nbsp;|&nbsp;
                                            <a href="https://usainternationalexperts.com" style="color:#999999; text-decoration:none;">
                                                www.usainternationalexperts.com
                                            </a>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
HTML;
}

function getFeedbackEmailText($fullName, $feedbackToken = '') {

    $fullName = trim((string)$fullName);
    $feedbackToken = trim((string)$feedbackToken);

    $feedbackUrl = 'https://usainternationalexperts.com/feedback';

    if ($feedbackToken !== '') {
        $feedbackUrl .= '?token=' . rawurlencode($feedbackToken);
    }

    return "Dear " . $fullName . ",

Greetings from USA INTERNATIONAL EXPERTS ADVANCEMENT.

First and foremost, we would like to express our sincere appreciation for choosing to benefit from the professional and globally oriented educational environment we provide.

You are currently participating in the International HR Professional Development Training Program organized by HR ACADEMY, our official representative in Azerbaijan. We are pleased to have received positive feedback regarding your active participation and engagement throughout the sessions.

As part of our ongoing commitment to maintaining high educational standards and continuously improving the participant experience, we would highly appreciate receiving your feedback on the program, including the quality of the sessions, the trainers’ delivery, and the support provided by the center.

We kindly invite you to share your views on the following questions:

1. Are the lessons delivered in accordance with the approved syllabus?
2. Does the trainer explain the topics in a clear and understandable manner?
3. Have you been provided with comprehensive information regarding the program?
4. Are the relevant learning materials shared with you at the end of each session?
5. How would you evaluate the overall quality of the program and the support provided by the center?

Your feedback is extremely valuable to us and will contribute to the continued improvement of our international training programs and participant services.

Share Your Feedback:
" . $feedbackUrl . "

Please note: Your feedback can be submitted only once.

Sincerely:
USA INTERNATIONAL EXPERTS ADVANCEMENT
info@usainternationalexperts.com
www.usainternationalexperts.com";
}
?>