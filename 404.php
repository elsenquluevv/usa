<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');

        :root {
            --primary: #008c94;
            --primary-dark: #005f66;
            --primary-light: rgba(0, 140, 148, 0.1);
            --text-main: #1a1a1a;
            --text-secondary: #64748b;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #f8fafc, #ffffff);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Error Wrapper */
        .error-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 24px;
            position: relative;
        }

        /* Decorative Background Elements */
        .error-wrapper::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--primary-light);
            filter: blur(100px);
            border-radius: 50%;
            top: 10%;
            left: -100px;
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 80px;
            max-width: 1200px;
            width: 100%;
        }

        /* Text Section */
        .text-content {
            flex: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        .error-code {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--primary);
            margin-bottom: 12px;
            display: inline-block;
        }

        .text-content h1 {
            font-size: clamp(40px, 5vw, 64px);
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #1a1a1a 0%, #008c94 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-content p {
            font-size: 18px;
            color: var(--text-secondary);
            line-height: 1.7;
            margin-bottom: 40px;
            max-width: 540px;
        }

        /* Modern Search Box */
        .search-box {
            display: flex;
            background: var(--white);
            border: 1px solid #e2e8f0;
            padding: 8px;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            border-color: var(--primary);
            box-shadow: 0 10px 25px -5px rgba(0, 140, 148, 0.15);
            transform: translateY(-2px);
        }

        .search-box input {
            flex: 1;
            padding: 12px 20px;
            border: none;
            outline: none;
            font-size: 16px;
            background: transparent;
        }

        .search-box button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0 28px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .search-box button:hover {
            background: var(--primary-dark);
            box-shadow: 0 4px 12px rgba(0, 140, 148, 0.3);
        }

        /* Buttons/Links */
        .actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 140, 148, 0.25);
        }

        .btn-outline {
            background: var(--white);
            color: var(--text-main);
            border: 1px solid #e2e8f0;
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        /* Image Side */
        .image-content {
            flex: 1;
            display: flex;
            justify-content: center;
            animation: fadeInRight 1s ease-out;
        }

        .image-content img {
            max-width: 110%;
            height: auto;
            filter: drop-shadow(0 20px 50px rgba(0,0,0,0.1));
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-25px) rotate(2deg); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Mobile Responsive */
        @media screen and (max-width: 992px) {
            .container {
                flex-direction: column-reverse;
                text-align: center;
                gap: 60px;
            }
            .text-content p {
                margin: 0 auto 40px auto;
            }
            .actions {
                justify-content: center;
            }
            .search-box {
                max-width: 500px;
                margin: 0 auto 40px auto;
            }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="error-wrapper">
        <div class="container">
            <div class="text-content">
                
                <h1>Page Not Found</h1>
                <p>The page you are looking for doesn't exist or has been moved. Don't worry, you can find your way back using the options below.</p>
                
               

                <div class="actions">
                    <a href="/" class="btn btn-primary">
                        <i class="fa-solid fa-house"></i> Back to Home
                    </a>
                    <a href="/contact" class="btn btn-outline">
                        <i class="fa-solid fa-envelope"></i> Contact Support
                    </a>
                </div>
            </div>

            <div class="image-content">
                <img src="https://omjsblog.files.wordpress.com/2023/07/errorimg.png" alt="404 Robot">
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>