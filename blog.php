<?php 
require_once 'config/db.php'; 

try {
    $query = "SELECT * FROM blog_posts ORDER BY publish_date DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Read the latest articles, insights, and updates on professional development, certifications, and global career trends.">

    <title>Blog | USA International Experts</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="icon" type="image/png" href="/images/sitelogo.png">

    <style>
        #preloader {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity .45s ease, visibility .45s ease;
        }

        #preloader.preloader-hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 3px solid #e6e7eb;
            border-top-color: #2563eb;
            animation: blogLoaderSpin .8s linear infinite;
        }

        @keyframes blogLoaderSpin {
            to {
                transform: rotate(360deg);
            }
        }

        #uiexBlogClean,
        #uiexBlogClean * {
            box-sizing: border-box;
        }

        #uiexBlogClean {
            --bc-bg: #ffffff;
            --bc-soft: #f7f7f8;
            --bc-card: #f4f4f5;
            --bc-border: #e6e7eb;
            --bc-text: #111114;
            --bc-muted: #73737c;
            --bc-muted-2: #9696a0;
            --bc-primary: #2563eb;
            --bc-primary-2: #1d4ed8;
            --bc-primary-soft: #eff6ff;

            width: 100%;
            background: #ffffff;
            color: var(--bc-text);
            font-family: "Inter", Arial, sans-serif;
            line-height: 1.5;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        #uiexBlogClean a {
            color: inherit;
        }

        #uiexBlogClean .bc-page-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        #uiexBlogClean .bc-shape {
            position: absolute;
            width: 420px;
            height: 220px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
            transform: rotate(-22deg);
        }

        #uiexBlogClean .bc-shape::before,
        #uiexBlogClean .bc-shape::after {
            content: "";
            position: absolute;
            inset: 34px;
            border: 1px solid rgba(17, 17, 20, 0.035);
            border-radius: 999px;
        }

        #uiexBlogClean .bc-shape::after {
            inset: 68px;
        }

        #uiexBlogClean .bc-shape-left {
            top: 30px;
            left: -145px;
        }

        #uiexBlogClean .bc-shape-right {
            top: 28px;
            right: -120px;
        }

        #uiexBlogClean .bc-grid-bg {
            position: absolute;
            top: 0;
            left: 50%;
            width: 760px;
            height: 360px;
            transform: translateX(-50%);
            background-image:
                linear-gradient(to right, rgba(17,17,20,0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(17,17,20,0.035) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: linear-gradient(to bottom, black, transparent 88%);
            opacity: .75;
        }

        #uiexBlogClean .bc-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
        }

        #uiexBlogClean .bc-hero {
            padding: 88px 0 48px;
            text-align: center;
        }

        #uiexBlogClean .bc-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 0 0 18px;
            padding: 9px 14px;
            border-radius: 999px;
            background: #ffffff;
            border: 1.5px solid rgba(37, 99, 235, 0.28);
            color: var(--bc-primary);
            font-size: 11px;
            line-height: 1;
            font-weight: 850;
            letter-spacing: .8px;
            text-transform: uppercase;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.08);
        }

        #uiexBlogClean .bc-badge i {
            font-size: 11px;
        }

        #uiexBlogClean .bc-title-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 34px;
            isolation: isolate;
        }

        #uiexBlogClean .bc-title-mark {
            position: absolute;
            z-index: -1;
            right: -18px;
            top: 50%;
            transform: translateY(-52%) rotate(7deg);
            font-size: clamp(92px, 12vw, 160px);
            line-height: 1;
            font-weight: 900;
            color: rgba(37, 99, 235, 0.075);
            font-family: "Inter", Arial, sans-serif;
            pointer-events: none;
            user-select: none;
            text-shadow: 0 18px 45px rgba(37, 99, 235, 0.10);
        }

        #uiexBlogClean .bc-title {
            position: relative;
            z-index: 2;
            margin: 0;
            color: var(--bc-text);
            font-size: clamp(36px, 5vw, 54px);
            line-height: 1.02;
            letter-spacing: -2.8px;
            font-weight: 850;
        }

        #uiexBlogClean .bc-title span {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: -2px;
        }

        #uiexBlogClean .bc-subtitle {
            max-width: 720px;
            margin: 14px auto 0;
            color: var(--bc-muted);
            font-size: 15px;
            line-height: 1.7;
            font-weight: 600;
        }

        #uiexBlogClean .bc-hero-pills {
            max-width: 760px;
            margin: 24px auto 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        #uiexBlogClean .bc-hero-pill {
            background: #ffffff;
            border: 1px solid #e6e7eb;
            border-radius: 999px;
            padding: 11px 12px;
            color: #222226;
            font-size: 12px;
            line-height: 1.2;
            font-weight: 750;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        #uiexBlogClean .bc-hero-pill i {
            color: var(--bc-primary);
            font-size: 11px;
        }

        #uiexBlogClean .bc-blog-section {
            padding: 26px 0 96px;
            position: relative;
            z-index: 2;
        }

        #uiexBlogClean .bc-blog-card-wrap {
            width: 100%;
            background: #f4f4f5;
            border: 1px solid rgba(17, 17, 20, 0.045);
            border-radius: 24px;
            padding: 18px;
            overflow: hidden;
        }

        #uiexBlogClean .bc-section-head {
            padding: 8px 6px 22px;
            text-align: center;
        }

        #uiexBlogClean .bc-section-title {
            margin: 0;
            color: var(--bc-text);
            font-size: 20px;
            line-height: 1.25;
            letter-spacing: -0.5px;
            font-weight: 850;
        }

        #uiexBlogClean .bc-section-text {
            max-width: 620px;
            margin: 7px auto 0;
            color: var(--bc-muted);
            font-size: 13px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexBlogClean .bc-blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        #uiexBlogClean .bc-blog-card {
            min-width: 0;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 20px;
            padding: 12px;
            overflow: hidden;
            transition: transform .24s ease, box-shadow .24s ease, border-color .24s ease;
            display: flex;
            flex-direction: column;
        }

        #uiexBlogClean .bc-blog-card:hover {
            transform: translateY(-5px);
            border-color: rgba(37, 99, 235, 0.25);
            box-shadow: 0 18px 36px rgba(37, 99, 235, 0.09);
        }

        #uiexBlogClean .bc-image-box {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 16px;
            overflow: hidden;
            background: #f7f7f8;
            position: relative;
        }

        #uiexBlogClean .bc-image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .45s ease, filter .45s ease;
        }

        #uiexBlogClean .bc-blog-card:hover .bc-image-box img {
            transform: scale(1.055);
        }

        #uiexBlogClean .bc-date-badge {
            position: absolute;
            left: 12px;
            bottom: 12px;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.9);
            border-radius: 999px;
            padding: 8px 12px;
            color: #202024;
            font-size: 11px;
            line-height: 1;
            font-weight: 850;
            box-shadow: 0 10px 18px rgba(17,17,20,0.10);
        }

        #uiexBlogClean .bc-blog-content {
            padding: 18px 8px 8px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        #uiexBlogClean .bc-category {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 11px;
            color: var(--bc-primary);
            font-size: 10.5px;
            line-height: 1.2;
            font-weight: 850;
            letter-spacing: .9px;
            text-transform: uppercase;
        }

        #uiexBlogClean .bc-category::before {
            content: "";
            width: 18px;
            height: 2px;
            border-radius: 999px;
            background: var(--bc-primary);
        }

        #uiexBlogClean .bc-blog-title {
            margin: 0 0 10px;
            color: var(--bc-text);
            font-size: 17px;
            line-height: 1.32;
            letter-spacing: -0.35px;
            font-weight: 850;
        }

        #uiexBlogClean .bc-blog-title a {
            text-decoration: none;
            color: inherit;
            transition: color .22s ease;
        }

        #uiexBlogClean .bc-blog-title a:hover {
            color: var(--bc-primary);
        }

        #uiexBlogClean .bc-excerpt {
            margin: 0 0 18px;
            color: var(--bc-muted);
            font-size: 12.8px;
            line-height: 1.65;
            font-weight: 600;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        #uiexBlogClean .bc-read-more {
            margin-top: auto;
            width: fit-content;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 16px;
            border: 1.5px solid var(--bc-primary);
            border-radius: 999px;
            background: #ffffff;
            color: var(--bc-primary);
            text-decoration: none;
            font-size: 12px;
            line-height: 1;
            font-weight: 850;
            transition: .22s ease;
        }

        #uiexBlogClean .bc-read-more:hover {
            background: var(--bc-primary);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.16);
        }

        #uiexBlogClean .bc-empty {
            grid-column: 1 / -1;
            background: #ffffff;
            border: 1px solid #dfe0e4;
            border-radius: 18px;
            padding: 34px 20px;
            text-align: center;
        }

        #uiexBlogClean .bc-empty-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: #ffffff;
            border: 2px solid var(--bc-primary);
            color: var(--bc-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-bottom: 14px;
        }

        #uiexBlogClean .bc-empty-title {
            margin: 0 0 7px;
            color: var(--bc-text);
            font-size: 16px;
            line-height: 1.35;
            font-weight: 850;
        }

        #uiexBlogClean .bc-empty-text {
            margin: 0;
            color: var(--bc-muted);
            font-size: 13px;
            line-height: 1.65;
            font-weight: 600;
        }

        #uiexBlogClean .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .7s ease, transform .7s ease;
        }

        #uiexBlogClean .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1024px) {
            #uiexBlogClean .bc-blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            #uiexBlogClean .bc-container {
                padding: 0 16px;
            }

            #uiexBlogClean .bc-hero {
                padding: 62px 0 30px;
            }

            #uiexBlogClean .bc-title-wrap {
                padding: 5px 24px;
            }

            #uiexBlogClean .bc-title-mark {
                right: -10px;
                font-size: 108px;
                opacity: .9;
            }

            #uiexBlogClean .bc-title {
                font-size: 38px;
                letter-spacing: -2px;
            }

            #uiexBlogClean .bc-subtitle {
                font-size: 13px;
            }

            #uiexBlogClean .bc-hero-pills,
            #uiexBlogClean .bc-blog-grid {
                grid-template-columns: 1fr;
            }

            #uiexBlogClean .bc-blog-section {
                padding: 18px 0 70px;
            }

            #uiexBlogClean .bc-blog-card-wrap {
                padding: 14px;
                border-radius: 20px;
            }

            #uiexBlogClean .bc-section-title {
                font-size: 18px;
            }
        }

        @media (max-width: 420px) {
            #uiexBlogClean .bc-title {
                font-size: 34px;
            }

            #uiexBlogClean .bc-title-mark {
                right: -14px;
                font-size: 92px;
            }

            #uiexBlogClean .bc-blog-title {
                font-size: 16px;
            }

            #uiexBlogClean .bc-read-more {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div id="preloader">
    <span class="loader"></span>
</div>

<?php include 'header.php'; ?>

<main id="uiexBlogClean">
    <div class="bc-page-bg">
        <div class="bc-grid-bg"></div>
        <div class="bc-shape bc-shape-left"></div>
        <div class="bc-shape bc-shape-right"></div>
    </div>

    <section class="bc-hero">
        <div class="bc-container">
            

            <div class="bc-title-wrap">
                <div class="bc-title-mark">?</div>
                <h1 class="bc-title">Our <span>blog</span></h1>
            </div>

            <p class="bc-subtitle">
                Read the latest articles, insights and expert perspectives on professional development,
                certifications, global career trends and international education standards.
            </p>

           
        </div>
    </section>

    <section class="bc-blog-section">
        <div class="bc-container">
            <div class="bc-blog-card-wrap">
                <div class="bc-section-head">
                    <h2 class="bc-section-title">Latest articles</h2>
                    <p class="bc-section-text">
                        Explore updates, professional guidance and useful knowledge from USA International Experts Advancement.
                    </p>
                </div>

                <div class="bc-blog-grid">
                    <?php if (count($posts) > 0): ?>
                        <?php foreach ($posts as $post): 
                            $date_timestamp = strtotime($post['publish_date']);
                            $formatted_date = date('d M, Y', $date_timestamp);
                            $link = "/blog/" . htmlspecialchars($post['slug']);
                            $image_path = !empty($post['image']) ? "elshan/" . $post['image'] : "images/placeholder-blog.jpg";
                        ?>

                        <article class="bc-blog-card reveal">
                            <div class="bc-image-box">
                                <span class="bc-date-badge"><?= htmlspecialchars($formatted_date) ?></span>

                                <img 
                                    src="<?= htmlspecialchars($image_path) ?>" 
                                    alt="<?= htmlspecialchars($post['title']) ?>"
                                    onerror="this.onerror=null;this.src='images/placeholder-blog.jpg';"
                                >
                            </div>

                            <div class="bc-blog-content">
                                <span class="bc-category">
                                    <?= htmlspecialchars($post['category']) ?>
                                </span>

                                <h3 class="bc-blog-title">
                                    <a href="<?= $link ?>">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                </h3>

                                <p class="bc-excerpt">
                                    <?= htmlspecialchars($post['excerpt']) ?>
                                </p>

                                <a href="<?= $link ?>" class="bc-read-more">
                                    Read article
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="bc-empty">
                            <div class="bc-empty-icon">
                                <i class="fa-regular fa-newspaper"></i>
                            </div>

                            <h3 class="bc-empty-title">No blog posts found</h3>
                            <p class="bc-empty-text">
                                New professional articles and updates will be published here soon.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<script>
    window.addEventListener("load", function() {
        const preloader = document.getElementById("preloader");

        if (preloader) {
            preloader.classList.add("preloader-hidden");

            setTimeout(function() {
                preloader.style.display = "none";
            }, 500);
        }
    });

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll("#uiexBlogClean .reveal").forEach(function(el) {
        observer.observe(el);
    });
</script>

</body>
</html>