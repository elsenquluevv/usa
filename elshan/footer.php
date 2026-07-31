<footer class="main-footer custom-footer">
    <div class="container-fluid px-md-5">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-left mb-2 mb-md-0">
                <span class="copyright-text">
                    &copy; <?= date('Y'); ?> <strong>usainternationalexperts.com</strong>. Bütün hüquqlar qorunur.
                </span>
            </div>
            
            <div class="col-md-6 text-center text-md-right">
                <div class="footer-links d-none d-sm-inline-block">
                    <a href="https://www.instagram.com/elsenquluev" class="footer-link">Developer : <strong>Elşən Quluyev</strong></a>
                    <span class="mx-2 text-muted">|</span>
                    
                    <span class="badge badge-version">v1.1</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Footer-in ümumi dizaynı */
    .custom-footer {
        background: var(--bg-card) !important;
        border-top: 1px solid var(--border) !important;
        padding: 1.5rem 0 !important;
        color: var(--text-muted) !important;
        transition: all 0.3s ease;
        margin-left: 280px !important; /* Sidebar boşluğu üçün */
    }

    @media (max-width: 991px) {
        .custom-footer { margin-left: 0 !important; }
    }

    /* Yazı stilləri */
    .copyright-text {
        font-size: 0.85rem;
        font-weight: 500;
    }

    .copyright-text strong {
        color: var(--primary);
    }

    .footer-link {
        color: var(--text-muted);
        font-size: 0.85rem;
        transition: color 0.2s;
        text-decoration: none !important;
    }

    .footer-link:hover {
        color: var(--primary);
    }

    /* Versiya etiketi */
    .badge-version {
        background: var(--bg-body);
        color: var(--text-muted);
        border: 1px solid var(--border);
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Dark Mode uyğunluğu */
    [data-theme="dark"] .custom-footer {
        background: #0b0f1a !important;
    }
</style>