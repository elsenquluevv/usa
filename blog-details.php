<?php 
require_once 'config/db.php'; // Bazaya bağlantı (PDO $pdo dəyişəni)

// URL-dən slug məlumatını alırıq
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (empty($slug)) {
    header("Location: blog.php");
    exit;
}

try {
    // 1. Mövcud bloq yazısını slug-a görə çəkirik
    $query = "SELECT * FROM blog_posts WHERE slug = :slug LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['slug' => $slug]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    // Əgər bloq tapılmazsa geri qaytarırıq
    if (!$post) {
        header("Location: blog.php");
        exit;
    }

    // 2. Yan tərəf (Sidebar) üçün digər son yazıları çəkirik
    $recent_query = "SELECT title, slug, publish_date, image FROM blog_posts WHERE slug != :slug ORDER BY publish_date DESC LIMIT 5";
    $recent_stmt = $pdo->prepare($recent_query);
    $recent_stmt->execute(['slug' => $slug]);
    $recent_posts = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Xəta baş verdi: " . $e->getMessage());
}

// Tarixi formatlayırıq
$publish_date = date('d M, Y', strtotime($post['publish_date']));
$image_path = !empty($post['image']) ? "elshan/" . $post['image'] : "https://via.placeholder.com/1200x600";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> - USA International Experts</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --blog-dark: #0A1128;
            --blog-blue: #007bff;
            --blog-text: #4b5563;
            --blog-gray-bg: #f9fafb;
            --blog-border: #f0f0f0;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--blog-dark); line-height: 1.8; margin: 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 5%; }
        
        /* Layout */
        .details-wrapper { display: grid; grid-template-columns: 2fr 1fr; gap: 50px; padding: 60px 0 100px; }

        /* Article Styles */
        .post-header { margin-bottom: 30px; }
        .post-badge { color: var(--blog-blue); font-weight: 800; text-transform: uppercase; font-size: 12px; letter-spacing: 2px; }
        .post-title { font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.2; margin: 10px 0 20px; letter-spacing: -2px; }
        
        .post-meta { display: flex; gap: 20px; color: var(--blog-text); font-size: 14px; font-weight: 600; margin-bottom: 30px; }
        .post-meta i { color: var(--blog-blue); }

        .featured-image { width: 100%; border-radius: 15px; margin-bottom: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

        .post-content { font-size: 17px; color: #333; }
        .post-content p { margin-bottom: 25px; }
        
        /* PDF Link Style */
        .pdf-download { 
            display: flex; align-items: center; gap: 15px; 
            background: var(--blog-gray-bg); padding: 20px; 
            border-radius: 10px; border: 1px dashed var(--blog-blue);
            margin: 40px 0; text-decoration: none; color: var(--blog-dark);
            transition: 0.3s;
        }
        .pdf-download:hover { background: #eef6ff; }
        .pdf-icon { font-size: 30px; color: #e74c3c; }

        /* Sidebar Styles */
        .sidebar { position: sticky; top: 20px; height: fit-content; }
        .widget { background: var(--blog-gray-bg); padding: 30px; border-radius: 12px; margin-bottom: 30px; }
        .widget-title { font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 2px solid var(--blog-border); padding-bottom: 10px; }
        
        .recent-post-item { display: flex; gap: 15px; margin-bottom: 20px; text-decoration: none; color: inherit; align-items: center; }
        .recent-thumb { width: 70px; height: 70px; border-radius: 8px; object-fit: cover; }
        .recent-info h5 { margin: 0; font-size: 14px; font-weight: 700; line-height: 1.4; transition: 0.3s; }
        .recent-post-item:hover h5 { color: var(--blog-blue); }
        .recent-date { font-size: 12px; color: var(--blog-text); }

        @media (max-width: 991px) {
            .details-wrapper { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <article class="container">
        <div class="details-wrapper">
            
            <main class="post-main">
                <header class="post-header">
                    <span class="post-badge"><?= htmlspecialchars($post['category']) ?></span>
                    <h1 class="post-title"><?= htmlspecialchars($post['title']) ?></h1>
                    
                    <div class="post-meta">
                        <span><i class="far fa-calendar-alt"></i> <?= $publish_date ?></span>
                        <?php if(!empty($post['read_time'])): ?>
                            <span><i class="far fa-clock"></i> <?= htmlspecialchars($post['read_time']) ?> min read</span>
                        <?php endif; ?>
                    </div>
                </header>

                <img src="/<?= $image_path ?>" class="featured-image" alt="<?= htmlspecialchars($post['title']) ?>">

                <div class="post-content">
                    <p style="font-weight: 600; font-size: 1.1rem; color: var(--blog-dark);">
                        <?= nl2br(htmlspecialchars($post['excerpt'])) ?>
                    </p>
                    
                    <hr style="border: 0; border-top: 1px solid var(--blog-border); margin: 30px 0;">

                    <?= $post['content'] // Əgər CKEditor kimi editor istifadə edirsinizsə nl2br-ə ehtiyac yoxdur ?>
                </div>

                <?php if(!empty($post['pdf_file'])): ?>
                <a href="elshan/<?= htmlspecialchars($post['pdf_file']) ?>" class="pdf-download" target="_blank">
                    <i class="fas fa-file-pdf pdf-icon"></i>
                    <div>
                        <div style="font-weight: 800;">Download Official PDF Report</div>
                        <div style="font-size: 13px; color: var(--blog-text);">Get the full insights in document format</div>
                    </div>
                </a>
                <?php endif; ?>
            </main>

            <aside class="sidebar">
                <div class="widget">
                    <h4 class="widget-title">Recent Posts</h4>
                    <?php foreach($recent_posts as $rp): 
                        $rp_thumb = !empty($rp['image']) ? "elshan/" . $rp['image'] : "https://via.placeholder.com/150";
                    ?>
                    <a href="blog-details.php?slug=<?= htmlspecialchars($rp['slug']) ?>" class="recent-post-item">
                        <img src="<?= $rp_thumb ?>" class="recent-thumb" alt="">
                        <div class="recent-info">
                            <h5><?= htmlspecialchars($rp['title']) ?></h5>
                            <span class="recent-date"><?= date('M d, Y', strtotime($rp['publish_date'])) ?></span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <div class="widget" style="background: var(--blog-dark); color: white;">
                    <h4 class="widget-title" style="color: white; border-color: rgba(255,255,255,0.1);">Need Help?</h4>
                    <p style="font-size: 14px; opacity: 0.8;">Contact our experts for professional guidance on your global business journey.</p>
                    <a href="contact.php" style="color: var(--blog-blue); text-decoration: none; font-weight: 800; font-size: 14px;">Contact Us <i class="fas fa-arrow-right"></i></a>
                </div>
            </aside>

        </div>
    </article>

    <?php include 'footer.php'; ?>

</body>
</html>