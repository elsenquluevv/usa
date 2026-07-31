<?php
/**
 * Institutional Operations Portal - USA International Experts
 * Authorization Level: Secure Government Standard
 * Brute-Force Shield: 3 Failed Attempts = 24 Hours Device Lock
 */

// Fetch client IP address securely
$client_ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
if (!filter_var($client_ip, FILTER_VALIDATE_IP)) {
    $client_ip = 'N/A';
}

// Generate a deterministic or mock identifier to emulate MAC/Session layer protection safely
$mock_mac = strtoupper(implode(':', str_split(substr(md5($client_ip . 'salt'), 0, 12), 2)));

// Security Layer: Device Block Management
$max_attempts = 3;
$lockout_duration = 86400; // 24 hours in seconds
$is_blocked = false;
$time_left = 0;

// Check if device is already locked via cookie
if (isset($_COOKIE['device_lockout'])) {
    $lockout_expiry = (int)$_COOKIE['device_lockout'];
    if ($lockout_expiry > time()) {
        $is_blocked = true;
        $time_left = $lockout_expiry - time();
    } else {
        // Lock expired, clear cookies
        setcookie('device_lockout', '', time() - 3600, "/");
        setcookie('failed_attempts', '', time() - 3600, "/");
        $_COOKIE['failed_attempts'] = 0;
    }
}

// Handle login logic and attempt counting
if (isset($_POST['login']) && !$is_blocked) {
    // This is a simulation hook. Integrate this with your actual master authentication controller.
    $auth_success = false; 

    if (!$auth_success) {
        $current_attempts = isset($_COOKIE['failed_attempts']) ? (int)$_COOKIE['failed_attempts'] + 1 : 1;
        
        if ($current_attempts >= $max_attempts) {
            $expiry_time = time() + $lockout_duration;
            setcookie('device_lockout', $expiry_time, $expiry_time, "/");
            $is_blocked = true;
            $time_left = $lockout_duration;
            $login->errors[] = "Security Violation: Device locked for 24 hours due to 3 failed validation attempts.";
        } else {
            setcookie('failed_attempts', $current_attempts, time() + $lockout_duration, "/");
            $login->errors[] = "Invalid credentials. Attempt " . $current_attempts . " of " . $max_attempts . ".";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>Management Portal | USA International Experts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gov-navy: #0f172a;
            --gov-navy-muted: #334155;
            --gov-gold: #9a3412;
            --border-elegant: #e2e8f0;
            --text-title: #0f172a;
            --text-paragraph: #475569;
            --action-blue: #1e40af;
            --action-blue-hover: #1e3a8a;
            --white: #ffffff;
            --bg-neutral: #f8fafc;
            --disabled-gray: #cbd5e1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
            letter-spacing: -0.01em;
        }

        html, body {
            background-color: var(--white);
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            position: relative;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .container {
            display: flex;
            width: 100%;
            height: 100%;
            position: relative;
            padding-top: 36px;
        }

        /* SECURITY BANNER - STATIC ON PC */
        .security-banner {
            background: var(--bg-neutral);
            border-bottom: 1px solid var(--border-elegant);
            padding: 8px 24px;
            font-size: 0.72rem;
            color: var(--text-paragraph);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 100;
            overflow: hidden;
        }

        .security-banner i {
            background: var(--bg-neutral);
            color: var(--gov-gold);
            font-size: 0.8rem;
            flex-shrink: 0;
            z-index: 2;
            padding-right: 4px;
        }

        .banner-text-scroller {
            display: block;
            white-space: nowrap;
            width: 100%;
        }

        /* PRIMARY ENTRY PANEL */
        .form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 24px 48px;
            background: var(--white);
            z-index: 10;
            height: 100%;
        }

        .login-container {
            width: 100%;
            max-width: 360px;
            display: flex;
            flex-direction: column;
            height: 100%;
            justify-content: space-between;
        }

        .login-content-inner {
            margin-top: auto;
            margin-bottom: auto;
            width: 100%;
        }

        /* BRANDING & HEADER - ENHANCED PC SIZE */
        .corporate-logo {
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 16px;
        }

        .corporate-logo img {
            max-height: 85px; /* Premium larger visibility on PC */
            max-width: 100%;
            object-fit: contain;
        }

        .panel-header h1 {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-title);
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .panel-header p {
            color: var(--text-paragraph);
            margin-bottom: 24px;
            font-size: 0.88rem;
            line-height: 1.45;
        }

        /* FORM ELEMENTS */
        .input-group {
            margin-bottom: 16px;
        }

        .input-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gov-navy-muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .field-alignment {
            position: relative;
        }

        input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border-elegant);
            border-radius: 4px;
            font-size: 0.92rem;
            outline: none;
            transition: all 0.15s ease-in-out;
            background: var(--bg-neutral);
            color: var(--text-title);
        }

        input:focus {
            border-color: var(--action-blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.06);
        }

        input:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .toggle-visibility {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-paragraph);
            cursor: pointer;
            padding: 6px;
            font-size: 0.9rem;
        }

        /* SUBMIT BUTTON WITH LOCKOUT STATES */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--gov-navy);
            color: var(--white);
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            margin-top: 8px;
            letter-spacing: 0.02em;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit:hover:not(:disabled) {
            background: var(--action-blue-hover);
        }

        .btn-submit:disabled {
            background: var(--disabled-gray);
            color: #64748b;
            cursor: not-allowed;
            border: 1px solid #cbd5e1;
        }

        /* NOTIFICATIONS */
        .alert {
            padding: 10px 14px;
            border-radius: 4px;
            font-size: 0.82rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            border: 1px solid #fee2e2;
            background: #fef2f2;
            color: #991b1b;
        }

        .panel-footer {
            font-size: 0.7rem;
            color: #94a3b8;
            text-align: left;
            line-height: 1.5;
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
        }

        /* RIGHT PANEL: TELEMETRY */
        .graphic-panel {
            flex: 1.1;
            background: var(--bg-neutral);
            border-left: 1px solid var(--border-elegant);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            color: var(--text-title);
            height: 100%;
        }

        .statement-block {
            max-width: 440px;
            margin-top: auto;
            margin-bottom: auto;
        }

        .statement-block h2 {
            font-size: 1.5rem;
            font-weight: 500;
            line-height: 1.35;
            margin-bottom: 12px;
            color: var(--gov-navy);
            letter-spacing: -0.02em;
        }

        .statement-block p {
            font-size: 0.88rem;
            line-height: 1.55;
            color: var(--text-paragraph);
        }

        .compliance-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            border-top: 1px solid var(--border-elegant);
            padding-top: 20px;
            width: 100%;
        }

        .grid-item {
            background: var(--white);
            border: 1px solid var(--border-elegant);
            padding: 12px 14px;
            border-radius: 4px;
            font-size: 0.72rem;
            color: var(--text-paragraph);
        }

        .grid-item strong {
            display: block;
            color: var(--gov-navy);
            font-size: 0.78rem;
            margin-bottom: 4px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }
        
        .grid-item span {
            font-family: 'Courier New', Courier, monospace;
            font-weight: 600;
            color: var(--gov-gold);
        }

        /* ==========================================================================
           RESPONSIVE OVERRIDES: MARQUEE ACTIVATED ONLY ON MOBILE
           ========================================================================== */
        @media (max-width: 900px) {
            html, body {
                overflow-y: auto; 
                height: auto;
            }
            .container {
                padding-top: 32px;
                height: auto;
                min-height: calc(100vh - 32px);
            }
            
            /* Enable scrolling marquee ONLY on mobile */
            .security-banner {
                position: fixed;
                padding: 6px 16px;
                height: 32px;
            }
            .banner-text-scroller {
                display: inline-block;
                padding-left: 100%;
                font-size: 0.65rem;
                letter-spacing: 0.02em;
                animation: govMarquee 22s linear infinite;
            }

            @keyframes govMarquee {
                0% { transform: translate3d(0, 0, 0); }
                100% { transform: translate3d(-100%, 0, 0); }
            }

            .corporate-logo img {
                max-height: 80px !important; 
            }

            .graphic-panel { 
                display: none; 
            }
            .form-panel {
                padding: 32px 20px;
                width: 100%;
                height: auto;
                min-height: calc(100vh - 32px);
            }
            .login-container {
                max-width: 100%;
                height: auto;
                gap: 20px;
            }
            .mobile-telemetry-hook {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                margin-top: 16px;
                border-top: 1px solid #f1f5f9;
                padding-top: 16px;
            }
        }

        .mobile-telemetry-hook {
            display: none;
        }
    </style>
</head>
<body>

<!-- COMPLIANCE BANNER -->
<div class="security-banner">

    <div class="banner-text-scroller">
        <strong>Official Notice:</strong> System access is restricted to authorized personnel. Session metadata is verified.
    </div>
</div>

<div class="container">
    <!-- SECURE VALIDATION CONTAINER -->
    <div class="form-panel">
        <div class="login-container">
            
            <div class="login-content-inner">
                <div class="corporate-logo">
                    <img src="https://usainternationalexperts.com/images/sitelogo.png" alt="USA International Experts Certified Identifier">
                </div>

                <div class="panel-header">
                    <h1>Admin Portal</h1>
                    <p>Please log in using your management credentials to access the system administration workspace.</p>
                </div>

                <div id="system-alert-hub">
                    <?php
                    if (isset($login) && $login->errors) {
                        foreach ($login->errors as $error) {
                            echo '<div class="alert"><i class="fas fa-circle-exclamation"></i> ' . htmlspecialchars($error) . '</div>';
                        }
                    }
                    if ($is_blocked) {
                        echo '<div class="alert" id="countdown-alert"><i class="fas fa-ban"></i> Access Denied. Terminal locked due to multiple failed cals.</div>';
                    }
                    ?>
                </div>

                <form method="post" action="" autocomplete="off">
                    <div class="input-group">
                        <label for="username_field">Username</label>
                        <div class="field-alignment">
                            <input type="text" id="username_field" name="user_name" placeholder="Enter username" required autofocus <?php echo $is_blocked ? 'disabled' : ''; ?>>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="password_field">Password</label>
                        <div class="field-alignment">
                            <input type="password" id="password_field" name="user_password" placeholder="••••••••" required <?php echo $is_blocked ? 'disabled' : ''; ?>>
                            <button type="button" class="toggle-visibility" id="cipherToggle" aria-label="Toggle input view state" <?php echo $is_blocked ? 'disabled' : ''; ?>>
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="login" id="submitBtn" class="btn-submit" <?php echo $is_blocked ? 'disabled' : ''; ?>>
                        <?php if ($is_blocked): ?>
                            <i class="fas fa-lock"></i> <span id="timer-display">Locked (24h)</span>
                        <?php else: ?>
                            Sign In
                        <?php endif; ?>
                    </button>
                </form>

                <div class="mobile-telemetry-hook">
                    <div class="grid-item">
                        <strong>Client IP</strong>
                        <span><?php echo $client_ip; ?></span>
                    </div>
                    <div class="grid-item">
                        <strong>Hardware ID</strong>
                        <span><?php echo $mock_mac; ?></span>
                    </div>
                </div>
            </div>

            <div class="panel-footer">
                &copy; <?php echo date('Y'); ?> USA INTERNATIONAL EXPERTS ADVANCEMENT.<br>
                Internal Operations System. All activities are protected under compliance terms.
            </div>
            
        </div>
    </div>

    <!-- REGULATORY METRICS DESKTOP MODULE -->
    <div class="graphic-panel">
        <div class="statement-block">
            <h2>Management Portal</h2>
            <p>Welcome to the central administrative hub. This interface grants access to operational controls, records validation, and executive utilities. Security tracking measures are enforced globally to maintain standard workflow compliance.</p>
        </div>

        <div class="compliance-grid">
            <div class="grid-item">
                <strong>Remote IP Address</strong>
                <span><?php echo $client_ip; ?></span>
            </div>
            <div class="grid-item">
                <strong>Gateway MAC Identifier</strong>
                <span><?php echo $mock_mac; ?></span>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const cipherToggle = document.getElementById('cipherToggle');
        const passwordField = document.getElementById('password_field');
        const submitBtn = document.getElementById('submitBtn');
        const timerDisplay = document.getElementById('timer-display');

        // Toggle input visibility masking
        if (cipherToggle && passwordField) {
            cipherToggle.addEventListener('click', () => {
                const secureState = passwordField.type === 'password';
                passwordField.type = secureState ? 'text' : 'password';
                cipherToggle.innerHTML = secureState ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
            });
        }

        // Live Countdown Clock Logic if Device Is Blocked
        let secondsLeft = <?php echo $time_left; ?>;
        if (secondsLeft > 0 && submitBtn && timerDisplay) {
            const interval = setInterval(() => {
                secondsLeft--;
                if (secondsLeft <= 0) {
                    clearInterval(interval);
                    location.reload(); // Refresh session mapping once timeout finishes
                    return;
                }
                
                let hours = Math.floor(secondsLeft / 3600);
                let minutes = Math.floor((secondsLeft % 3600) / 60);
                let seconds = secondsLeft % 60;
                
                hours = hours < 10 ? '0' + hours : hours;
                minutes = minutes < 10 ? '0' + minutes : minutes;
                seconds = seconds < 10 ? '0' + seconds : seconds;
                
                timerDisplay.textContent = `Locked (${hours}:${minutes}:${seconds})`;
            }, 1000);
        }

        // Automatic structural fade out for alerts (except lockout warning blocks)
        setTimeout(() => {
            const reactiveAlerts = document.querySelectorAll('.alert:not(#countdown-alert)');
            reactiveAlerts.forEach(alertInstance => {
                alertInstance.style.opacity = '0';
                alertInstance.style.transition = 'opacity 0.4s ease-out';
                setTimeout(() => alertInstance.remove(), 400);
            });
        }, 5000);
    });
</script>

</body>
</html>