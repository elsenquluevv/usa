<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - USA International Experts</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --site-dark: #0A1128; --site-blue: #007bff; --site-white: #ffffff;
            --site-soft-gray: #f9fafb; --site-border: #f0f3f7; --site-text: #4b5563;
            --site-transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--site-white); color: var(--site-dark); line-height: 1.6; }
        .site-container { max-width: 900px; margin: 0 auto; padding: 0 5%; }
        .legal-hero { padding: 100px 0 60px; border-bottom: 1px solid var(--site-border); margin-bottom: 60px; }
        .hero-badge { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 3px; color: var(--site-blue); margin-bottom: 20px; display: block; }
        .legal-hero h1 { font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 800; letter-spacing: -3px; line-height: 1.1; margin-bottom: 20px; }
        .legal-body { padding-bottom: 120px; }
        .legal-item { margin-bottom: 50px; }
        .legal-item h2 { font-size: 24px; font-weight: 800; margin-bottom: 15px; letter-spacing: -1px; display: flex; align-items: center; gap: 15px; }
        .legal-item h2 i { color: var(--site-blue); font-size: 18px; }
        .legal-item p { color: var(--site-text); font-size: 17px; line-height: 1.8; }
        .back-home { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; color: var(--site-dark); font-weight: 700; font-size: 14px; margin-bottom: 30px; transition: var(--site-transition); }
        .back-home:hover { color: var(--site-blue); transform: translateX(-5px); }
        .reveal { opacity: 0; transform: translateY(30px); transition: var(--site-transition); }
        .reveal.active { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <main class="site-container">
        <section class="legal-hero reveal">
            <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
            <span class="hero-badge">Data Protection</span>
            <h1>Privacy Policy</h1> 
        </section>
        <section class="legal-body reveal">
            <div class="legal-item">
                <h2><i class="fas fa-user-shield"></i> Personal Data</h2>
                <p>We collect only the necessary information required for professional certification and training. Your personal data is stored securely and is never sold to third parties.</p>
            </div>
            <div class="legal-item">
                <h2><i class="fas fa-database"></i> Usage Information</h2>
                <p>The information we gather is used to improve our worldwide training services and to provide tailored strategic solutions for our experts.</p>
            </div>
        </section>
    </main>
    <?php include 'footer.php'; ?>
    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('active'); });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>
</body>
</html>