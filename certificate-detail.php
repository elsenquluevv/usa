<?php
declare(strict_types=1);

require_once 'config/db.php';

$certificateId = trim($_GET['id'] ?? '');
$certificate = null;

if ($certificateId !== '') {
    $stmt = $pdo->prepare("
        SELECT id, certificate_id, student_name, course_name, issue_date, status, country, file_path, idcard, created_at
        FROM certificates 
        WHERE certificate_id = :cert_id 
        LIMIT 1
    ");
    $stmt->execute(['cert_id' => $certificateId]);
    $certificate = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($certificate) {
        $issueTime = strtotime((string)($certificate['issue_date'] ?? ''));
        $validTime = $issueTime ? strtotime('+3 years', $issueTime) : false;
        $certificate['valid_thru'] = $validTime ? date('d M Y', $validTime) : '-';
        $certificate['issue_date_fmt'] = $issueTime ? date('d M Y', $issueTime) : '-';

        $createdTime = strtotime((string)($certificate['created_at'] ?? ''));
        $certificate['created_at_fmt'] = $createdTime ? date('d M Y, H:i', $createdTime) : '-';

        $statusRaw = strtolower(trim((string)($certificate['status'] ?? '')));
        $isActiveStatus = in_array($statusRaw, ['active', 'valid', 'verified', '1'], true);
        $certificate['status_label'] = $certificate['status'] !== null && $certificate['status'] !== ''
            ? ucwords(str_replace(['_', '-'], ' ', (string)$certificate['status']))
            : 'Unknown';
        $certificate['status_is_active'] = $isActiveStatus;

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'usainternationalexperts.com';
        $certificate['verify_url'] = $scheme . '://' . $host . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . '?id=' . rawurlencode((string)$certificate['certificate_id']);
    }
}

include 'header.php';
?>

<link rel="icon" type="image/png" href="/images/sitelogo.png">
<link rel="shortcut icon" type="image/png" href="/images/sitelogo.png">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['Manrope', 'ui-sans-serif', 'system-ui'],
          display: ['Sora', 'ui-sans-serif', 'system-ui'],
          mono: ['"Space Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
        },
        colors: {
          ink: {
            50: '#FAFAFB', 100: '#F0EFEF', 200: '#E1DFDF', 300: '#C7C4C6',
            400: '#9B979C', 500: '#716C74', 600: '#524D56', 700: '#3B3740',
            800: '#28242B', 950: '#16141A',
          },
          signet: { 50: '#EEF0FB', 100: '#DBDFF7', 400: '#4450A6', 500: '#2B3583', 600: '#212A6B', 700: '#1A2257' },
          crimson: { 50: '#FBEEEE', 100: '#F4D8D9', 400: '#B23C46', 500: '#9A2E38', 600: '#7E2029', 700: '#63161D' },
          verified: { 50: '#E8F5EE', 500: '#0F6E4E', 600: '#0B5A3F' },
        },
        boxShadow: {
          soft: '0 1px 2px rgba(22,20,26,0.04), 0 10px 24px -16px rgba(22,20,26,0.16)',
        },
      },
    },
  };
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Manrope:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://unpkg.com/lenis@1.1.14/dist/lenis.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@floating-ui/core@1.6.0/dist/floating-ui.core.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@floating-ui/dom@1.6.3/dist/floating-ui.dom.umd.min.js"></script>

<style>
  .cert-font { font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif; }
  .chip-row::-webkit-scrollbar { display: none; }
  .chip-row { -ms-overflow-style: none; scrollbar-width: none; }
  #floating-tooltip { position: absolute; top: 0; left: 0; width: max-content; pointer-events: none; }
  ::selection { background: #DBDFF7; }

  #app-container {
    filter: blur(16px);
    opacity: 0;
    transform: scale(0.98);
    transition: filter 0.8s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.8s ease, transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: filter, opacity, transform;
  }
  #app-container.is-loaded {
    filter: blur(0px);
    opacity: 1;
    transform: scale(1);
  }

  .ledger-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 2px;
    border-bottom: 1px solid #F0EFEF;
  }
  .ledger-row:last-child { border-bottom: none; }

  .avatar-ring-wrap { position: relative; width: 68px; height: 96px; }
  .avatar-photo-frame {
    position: absolute;
    inset: 0;
    border-radius: 12px;
    background: #FAFAFB;
    padding: 2px;
    z-index: 1;
    border: 1px solid rgba(225, 223, 223, 0.8);
    box-shadow: 0 4px 16px -4px rgba(33, 42, 107, 0.08);
  }

  @media (prefers-reduced-motion: reduce) {
    * { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
    #app-container { filter: none !important; transform: none !important; transition: opacity 0.3s ease !important; }
  }

  .icon-badge {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9999px;
    background: var(--badge-bg, #FAFAFB);
    border: 1px solid var(--badge-border, #E1DFDF);
    transition: border-color 0.2s ease, transform 0.2s ease;
  }
  .icon-badge svg { color: var(--badge-icon, #716C74); }
  .icon-badge:hover { transform: translateY(-1px); }
  .icon-badge-ink       { --badge-bg:#F0EFEF; --badge-border:#E1DFDF; --badge-icon:#3B3740; }
  .icon-badge-verified  { --badge-bg:#E8F5EE; --badge-border:#BFE3D0; --badge-icon:#0B5A3F; }
  .icon-badge-crimson   { --badge-bg:#FBEEEE; --badge-border:#EFC3C6; --badge-icon:#7E2029; }
  .icon-badge-signet    { --badge-bg:#EEF0FB; --badge-border:#C7CDF0; --badge-icon:#212A6B; }
  .icon-badge-ink-light { --badge-bg:#FAFAFB; --badge-border:#E1DFDF; --badge-icon:#9B979C; }

  .tilt-card {
    transition: transform 0.2s ease, border-color 0.2s ease;
    will-change: transform;
  }

  .qr-scan-frame { position: relative; overflow: hidden; }
  .qr-scan-frame::after {
    content: '';
    position: absolute;
    left: 5%; right: 5%;
    height: 1.5px;
    background: linear-gradient(90deg, transparent, #2B3583, transparent);
    animation: qr-scan-sweep 2.6s ease-in-out infinite;
  }
  @keyframes qr-scan-sweep {
    0%   { top: 6%;  opacity: 0; }
    12%  { opacity: 1; }
    50%  { top: 94%; opacity: 1; }
    62%  { opacity: 0; }
    100% { top: 6%;  opacity: 0; }
  }
  #qr-trigger { cursor: zoom-in; }

  #qr-modal {
    position: fixed; inset: 0; z-index: 60;
    display: flex; align-items: center; justify-content: center;
    background: rgba(22,20,26,0.55);
    backdrop-filter: blur(6px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease;
    padding: 24px;
  }
  #qr-modal.is-open { opacity: 1; pointer-events: auto; }
  #qr-modal-card {
    transform: scale(0.7) translateY(12px);
    opacity: 0;
    transition: transform 0.35s cubic-bezier(0.22,1,0.36,1), opacity 0.3s ease;
  }
  #qr-modal.is-open #qr-modal-card { transform: scale(1) translateY(0); opacity: 1; }
  .qr-modal-scan-frame { position: relative; overflow: hidden; border-radius: 12px; }
  .qr-modal-scan-frame::after {
    content: '';
    position: absolute;
    left: 4%; right: 4%;
    height: 2px;
    background: linear-gradient(90deg, transparent, #2B3583, transparent);
    animation: qr-scan-sweep 2s ease-in-out infinite;
  }

  @media (prefers-reduced-motion: reduce) {
    .qr-scan-frame::after, .qr-modal-scan-frame::after { animation: none; }
    .icon-badge, .tilt-card { transform: none !important; }
  }

  .deco-layer {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
    z-index: 0;
  }

  .deco-blob {
    position: absolute;
    border-radius: 9999px;
    filter: blur(46px);
    opacity: 0.16;
    animation: deco-blob-drift 12s ease-in-out infinite;
  }
  .deco-blob-yellow { background: radial-gradient(circle, rgba(251,197,49,0.7) 0%, transparent 70%); }
  .deco-blob-blue   { background: radial-gradient(circle, rgba(59,107,240,0.7) 0%, transparent 70%); }
  .deco-blob-red    { background: radial-gradient(circle, rgba(240,71,59,0.7) 0%, transparent 70%); }

  @keyframes deco-blob-drift {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33%      { transform: translate(16px, -18px) scale(1.08); }
    66%      { transform: translate(-14px, 12px) scale(0.94); }
  }

  .deco-arrow {
    position: absolute;
    opacity: 0;
    animation: deco-arrow-move 5.5s ease-in-out infinite;
    filter: drop-shadow(0 2px 6px rgba(22,20,26,0.12));
  }
  .deco-arrow svg { width: 100%; height: 100%; display: block; }
  @keyframes deco-arrow-move {
    0%   { opacity: 0; transform: translate(0, 0) rotate(var(--deco-rot, 0deg)) scale(0.8); }
    14%  { opacity: 0.85; }
    50%  { opacity: 0.85; transform: translate(var(--deco-dx, 16px), var(--deco-dy, -12px)) rotate(var(--deco-rot, 0deg)) scale(1); }
    86%  { opacity: 0.85; }
    100% { opacity: 0; transform: translate(0, 0) rotate(var(--deco-rot, 0deg)) scale(0.8); }
  }

  .deco-spark {
    position: absolute;
    animation: deco-spark-twinkle 2.6s ease-in-out infinite;
  }
  .deco-spark svg { width: 100%; height: 100%; display: block; }
  @keyframes deco-spark-twinkle {
    0%, 100% { opacity: 0.15; transform: scale(0.6) rotate(0deg); }
    50%      { opacity: 1;    transform: scale(1.05) rotate(20deg); }
  }

  @media (prefers-reduced-motion: reduce) {
    .deco-blob, .deco-arrow, .deco-spark { animation: none !important; opacity: 0.15; }
  }
</style>

<div class="cert-font bg-white min-h-[80vh] flex justify-center px-4 py-6 sm:py-10 relative">

  <div class="deco-layer" aria-hidden="true">
    <span class="deco-blob deco-blob-yellow" style="width:160px; height:160px; top:-40px; left:-50px; animation-delay:0s;"></span>
    <span class="deco-blob deco-blob-blue"   style="width:180px; height:180px; top:30%;  right:-60px; animation-delay:2s;"></span>
    <span class="deco-blob deco-blob-red"    style="width:150px; height:150px; bottom:-40px; left:-40px; animation-delay:4s;"></span>

    <span class="deco-arrow" style="width:26px; height:26px; top:10%; right:12%; color:#F5B301; --deco-rot:-18deg; --deco-dx:-10px; --deco-dy:10px; animation-delay:0.4s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
    </span>
    <span class="deco-arrow" style="width:22px; height:22px; top:44%; left:6%; color:#2B5CE8; --deco-rot:22deg; --deco-dx:12px; --deco-dy:-8px; animation-delay:1.8s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
    </span>
    <span class="deco-arrow" style="width:24px; height:24px; top:72%; right:10%; color:#E8352B; --deco-rot:-10deg; --deco-dx:-12px; --deco-dy:-12px; animation-delay:3.2s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
    </span>

    <span class="deco-spark" style="width:16px; height:16px; top:6%;  left:16%; color:#FBC531; animation-delay:0.2s;">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8L12 2z"/></svg>
    </span>
    <span class="deco-spark" style="width:12px; height:12px; top:22%; right:8%;  color:#3B6BF0; animation-delay:1.1s;">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8L12 2z"/></svg>
    </span>
    <span class="deco-spark" style="width:14px; height:14px; bottom:16%; left:10%; color:#F0473B; animation-delay:1.9s;">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8L12 2z"/></svg>
    </span>
    <span class="deco-spark" style="width:10px; height:10px; bottom:8%; right:18%; color:#FBC531; animation-delay:0.7s;">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8L12 2z"/></svg>
    </span>
  </div>

  <div id="app-container" class="w-full max-w-md sm:max-w-lg relative z-10">

    <?php if ($certificate): ?>
      <?php
        $hasPhoto = !empty(trim((string)($certificate['file_path'] ?? '')));
        $photoPath = $hasPhoto ? 'elshan/uploads/' . htmlspecialchars($certificate['file_path']) : null;
        $statusBadgeClasses = $certificate['status_is_active']
            ? 'bg-verified-500 text-white'
            : 'bg-crimson-500 text-white';
        $statusTextClasses = $certificate['status_is_active']
            ? 'text-verified-600'
            : 'text-crimson-600';
        $statusIconBadge = $certificate['status_is_active'] ? 'icon-badge-verified' : 'icon-badge-crimson';
      ?>

      <div class="cert-anim opacity-0 text-center mb-5">
        <h1 class="font-display text-[21px] leading-tight font-medium tracking-tight text-ink-950 mt-1">Certificate Verification</h1>
      </div>

      <div class="cert-anim opacity-0 flex items-center gap-4 mb-5">
        <?php if ($hasPhoto): ?>
        <div class="relative shrink-0 avatar-box-parent">
          <div class="avatar-ring-wrap">
            <div class="avatar-photo-frame">
              <div class="w-full h-full rounded-[10px] bg-ink-50 overflow-hidden flex items-center justify-center">
                <img src="<?= $photoPath; ?>" alt="<?= htmlspecialchars($certificate['student_name']); ?>" class="w-full h-full object-cover rounded-[10px]" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($certificate['student_name']); ?>&background=EEF0FB&color=212A6B&bold=true';">
              </div>
            </div>
          </div>
        </div>
        <?php endif; ?>
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-2 mb-0.5 flex-wrap">
            <h2 class="font-display text-[16.5px] font-medium tracking-tight text-ink-950 truncate"><?= htmlspecialchars($certificate['student_name']); ?></h2>
            <span class="shrink-0 inline-flex items-center gap-1 <?= $statusBadgeClasses; ?> px-2 py-0.5 rounded-full text-[9.5px] font-semibold uppercase tracking-wide">
              <?= htmlspecialchars($certificate['status_label']); ?>
            </span>
          </div>
          <p class="text-[12px] text-ink-500 truncate"><?= htmlspecialchars($certificate['course_name']); ?> &middot; <?= htmlspecialchars($certificate['country']); ?></p>
          <div class="flex items-center gap-0.5 mt-1.5">
            <?php for ($i = 0; $i < 5; $i++): ?>
              <i data-lucide="star" class="w-3 h-3 text-crimson-500 fill-crimson-500"></i>
            <?php endfor; ?>
          </div>
        </div>
      </div>

      <div class="cert-anim opacity-0 flex items-center justify-between gap-2 border-b border-ink-100 pb-3 mb-4">
        <div class="min-w-0">
          <span class="block text-[9.5px] font-semibold uppercase tracking-[0.14em] text-ink-400 mb-0.5">Certificate ID</span>
          <span class="font-mono text-[13px] font-bold text-ink-800 tracking-wide truncate"><?= htmlspecialchars($certificate['certificate_id']); ?></span>
        </div>
        <button id="copy-id-btn" data-copy="<?= htmlspecialchars($certificate['certificate_id']); ?>" aria-label="Copy certificate ID" class="shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-ink-500 hover:bg-signet-50 hover:text-signet-600 transition-colors">
          <i data-lucide="copy" class="w-3.5 h-3.5"></i>
        </button>
      </div>

      <div class="cert-anim opacity-0 chip-row flex items-center gap-2 overflow-x-auto mb-6 pb-1">
        <span class="shrink-0 inline-flex items-center gap-1.5 border border-signet-100 bg-signet-50 text-signet-600 text-[11.5px] font-medium px-3 py-1 rounded-full">
          <i data-lucide="shield" class="w-3 h-3"></i> SHA-256 Secured
        </span>
        <span class="shrink-0 inline-flex items-center gap-1.5 border border-ink-200 text-ink-600 text-[11.5px] font-medium px-3 py-1 rounded-full">
          <i data-lucide="globe" class="w-3 h-3 text-ink-400"></i> <?= htmlspecialchars($certificate['country']); ?>
        </span>
        <span class="shrink-0 inline-flex items-center gap-1.5 border border-signet-100 bg-signet-50 text-signet-600 text-[11.5px] font-medium px-3 py-1 rounded-full">
          <i data-lucide="calendar" class="w-3 h-3"></i> Valid until <?= htmlspecialchars($certificate['valid_thru']); ?>
        </span>
      </div>

      <div id="cert-card" class="cert-anim opacity-0 mb-6">
        <span class="block text-[9.5px] font-semibold uppercase tracking-[0.14em] text-ink-400 mb-1">Record Details</span>

        <div class="ledger-row tilt-card">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="icon-badge icon-badge-ink-light w-6 h-6 shrink-0"><i data-lucide="fingerprint" class="w-3 h-3"></i></div>
            <span class="text-[12.5px] text-ink-500">Certificate ID</span>
          </div>
          <span class="font-mono text-[12.5px] font-bold text-ink-800 truncate text-right"><?= htmlspecialchars($certificate['certificate_id']); ?></span>
        </div>

        <div class="ledger-row tilt-card">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="icon-badge icon-badge-ink-light w-6 h-6 shrink-0"><i data-lucide="user" class="w-3 h-3"></i></div>
            <span class="text-[12.5px] text-ink-500">Full Name</span>
          </div>
          <span class="text-[13px] font-semibold text-ink-800 truncate text-right"><?= htmlspecialchars($certificate['student_name']); ?></span>
        </div>

        <div class="ledger-row tilt-card">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="icon-badge icon-badge-ink-light w-6 h-6 shrink-0"><i data-lucide="graduation-cap" class="w-3 h-3"></i></div>
            <span class="text-[12.5px] text-ink-500">Course / Training</span>
          </div>
          <span class="text-[13px] font-semibold text-ink-800 truncate text-right"><?= htmlspecialchars($certificate['course_name']); ?></span>
        </div>

        <div class="ledger-row tilt-card">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="icon-badge icon-badge-ink-light w-6 h-6 shrink-0"><i data-lucide="globe" class="w-3 h-3"></i></div>
            <span class="text-[12.5px] text-ink-500">Country</span>
          </div>
          <span class="text-[13px] font-semibold text-ink-800 truncate text-right"><?= htmlspecialchars($certificate['country']); ?></span>
        </div>

        <div class="ledger-row tilt-card">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="icon-badge <?= $statusIconBadge; ?> w-6 h-6 shrink-0"><i data-lucide="badge-check" class="w-3 h-3"></i></div>
            <span class="text-[12.5px] text-ink-500">Status</span>
          </div>
          <span class="text-[13px] font-bold truncate text-right <?= $statusTextClasses; ?>"><?= htmlspecialchars($certificate['status_label']); ?></span>
        </div>

        <div class="ledger-row tilt-card">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="icon-badge icon-badge-signet w-6 h-6 shrink-0"><i data-lucide="calendar-clock" class="w-3 h-3"></i></div>
            <span class="text-[12.5px] text-ink-500">Valid Until</span>
          </div>
          <span class="text-[13px] font-semibold text-ink-800 truncate text-right"><?= htmlspecialchars($certificate['valid_thru']); ?></span>
        </div>
      </div>

      <div class="cert-anim opacity-0 tilt-card flex items-center justify-between border border-ink-100 rounded-2xl px-3.5 py-3 mb-4">
        <div class="flex items-center gap-3">
          <div id="qr-trigger" class="shrink-0" role="button" tabindex="0" aria-label="Zoom in on QR code">
            <div class="qr-scan-frame w-11 h-11 rounded-lg border border-ink-200 bg-white p-1 flex items-center justify-center transition-transform hover:scale-105">
              <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($certificate['verify_url']); ?>" alt="QR Code" class="w-full h-full">
            </div>
          </div>
          <div>
            <span class="block font-display text-[11.5px] font-medium tracking-tight text-ink-950">Scan to Verify</span>
            <small class="text-[10px] text-ink-400">Tap to zoom &middot; encrypted link</small>
          </div>
        </div>
        <button id="share-btn" data-link="<?= htmlspecialchars($certificate['verify_url']); ?>" aria-label="Share this verification link" class="inline-flex items-center gap-1.5 rounded-full bg-signet-700 text-white text-[12px] font-semibold px-4 py-2 hover:bg-signet-600 transition-colors">
          <i data-lucide="share-2" class="w-3.5 h-3.5"></i> Share
        </button>
      </div>

      <div class="cert-anim opacity-0 tilt-card border border-ink-100 rounded-2xl p-4 mb-4 text-center bg-white">
        <span class="block text-[9.5px] font-semibold uppercase tracking-[0.14em] text-ink-400 mb-2">CERTIFICATE ID</span>
        <div class="inline-block bg-white p-2 rounded-lg border border-ink-200">
          <img src="https://barcode.tec-it.com/barcode.ashx?data=<?= urlencode($certificate['certificate_id']); ?>&code=Code128&dpi=96&dataseparator=" alt="Barcode" class="h-14 w-auto mx-auto object-contain">
        </div>
        <p class="font-mono text-[12px] font-bold text-ink-800 tracking-wider mt-2"><?= htmlspecialchars($certificate['certificate_id']); ?></p>
      </div>

      <div class="cert-anim opacity-0 mb-5">
        <a href="javascript:history.back()" class="action-btn group flex items-center justify-center gap-2 rounded-full border border-ink-200 px-4 py-2.5 text-[12.5px] font-medium text-ink-600 hover:border-signet-300 hover:text-signet-600 transition-colors w-full">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
        </a>
      </div>

      <div class="cert-anim opacity-0 rounded-2xl px-5 py-5 relative overflow-hidden shadow-xl mb-4 text-white bg-signet-700">
        <div class="absolute -right-4 -bottom-4 w-28 h-28 opacity-25 pointer-events-none z-10">
          <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/Objects/Shield.png" alt="3D Shield" class="w-full h-full object-contain">
        </div>

        <div class="flex items-center gap-4 relative z-20">
          <div class="w-12 h-12 shrink-0 bg-white/15 backdrop-blur-md rounded-xl p-2 flex items-center justify-center border border-white/30 shadow-inner">
            <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/Objects/Shield.png" alt="3D Shield" class="w-full h-full object-contain drop-shadow-md">
          </div>
          <div>
            <h3 class="font-display text-[13.5px] font-semibold tracking-tight text-white mb-1">About This Verification</h3>
            <p class="text-[11.5px] leading-relaxed text-white/90">
              This page confirms that the certificate details shown above are recorded in our official database.
              Each certificate carries a unique ID and a SHA-256 secured verification link, so anyone can confirm
              its authenticity at any time by scanning the QR code or visiting this page directly.
            </p>
          </div>
        </div>
      </div>

    <?php else: ?>
      <div id="cert-card" class="opacity-0 border border-ink-100 rounded-3xl p-8 text-center">
        <i data-lucide="alert-circle" class="w-9 h-9 text-crimson-500 mx-auto mb-3"></i>
        <p class="text-sm text-ink-500 mb-5">Certificate record not found, or the provided ID is invalid.</p>
        <a href="javascript:history.back()" class="inline-flex items-center gap-1.5 rounded-full border border-ink-200 px-4 py-2 text-[12px] font-semibold text-ink-800 hover:border-signet-300 hover:text-signet-600 transition-colors">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Go Back
        </a>
      </div>
    <?php endif; ?>

  </div>
</div>

<div id="floating-tooltip" role="tooltip" class="hidden z-50 rounded-md bg-ink-950 px-2.5 py-1.5 text-[11px] font-medium text-white shadow-lg">
  <span id="floating-tooltip-text"></span>
  <div id="floating-tooltip-arrow" class="absolute w-2 h-2 bg-ink-950 rotate-45"></div>
</div>

<?php if ($certificate): ?>
<div id="qr-modal" class="cert-font">
  <div id="qr-modal-card" class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-xs text-center relative border border-ink-100">
    <button id="qr-modal-close" aria-label="Close QR code viewer" class="absolute top-3 right-3 w-8 h-8 rounded-full hover:bg-ink-50 flex items-center justify-center text-ink-500 transition-colors">
      <i data-lucide="x" class="w-4 h-4"></i>
    </button>
    <div class="icon-badge icon-badge-signet w-9 h-9 mx-auto mb-3">
      <i data-lucide="scan-line" class="w-[18px] h-[18px]"></i>
    </div>
    <h3 class="font-display text-[15px] font-medium tracking-tight text-ink-950 mb-1">Scan to Verify</h3>
    <p class="text-[11.5px] text-ink-400 mb-4">Point your camera at the code below</p>
    <div class="qr-modal-scan-frame border border-ink-200 bg-white p-3 inline-block">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=<?= urlencode($certificate['verify_url']); ?>" alt="QR Code" class="w-56 h-56">
    </div>
    <p class="font-mono text-[10px] text-ink-400 mt-4 truncate"><?= htmlspecialchars($certificate['verify_url']); ?></p>
  </div>
</div>
<?php endif; ?>

<script>
  document.addEventListener('DOMContentLoaded', () => {

    if (window.lucide) lucide.createIcons();

    requestAnimationFrame(() => {
      setTimeout(() => {
        const appContainer = document.getElementById('app-container');
        if (appContainer) {
          appContainer.classList.add('is-loaded');
        }
      }, 80);
    });

    if (window.Lenis) {
      const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
      function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
      requestAnimationFrame(raf);
    }

    if (window.gsap) {
      const rows = document.querySelectorAll('.cert-anim');
      const tl = gsap.timeline({ defaults: { ease: 'power3.out' } })
        .fromTo(rows, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.45, stagger: 0.08, delay: 0.1 });

      const titleEl = document.querySelector('h1.font-display');
      if (titleEl) {
        gsap.fromTo(titleEl,
          { opacity: 0, y: 10, filter: 'blur(4px)' },
          { opacity: 1, y: 0, filter: 'blur(0px)', duration: 0.6, ease: 'power2.out', delay: 0.05 }
        );
      }

      const statusBadge = document.querySelector('.cert-anim .rounded-full.uppercase');
      if (statusBadge) {
        gsap.to(statusBadge, {
          scale: 1.05,
          duration: 1.4,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut',
          delay: 1
        });
      }

      const ledgerRows = document.querySelectorAll('.ledger-row');
      if (ledgerRows.length) {
        gsap.fromTo(ledgerRows,
          { opacity: 0, x: -12 },
          { opacity: 1, x: 0, duration: 0.4, stagger: 0.06, ease: 'power2.out', delay: 0.3 }
        );
        ledgerRows.forEach((row) => {
          const icon = row.querySelector('.icon-badge');
          row.addEventListener('mouseenter', () => {
            gsap.to(row, { backgroundColor: 'rgba(238,240,251,0.5)', duration: 0.2 });
            if (icon) gsap.to(icon, { scale: 1.15, rotate: 6, duration: 0.25, ease: 'back.out(2)' });
          });
          row.addEventListener('mouseleave', () => {
            gsap.to(row, { backgroundColor: 'rgba(238,240,251,0)', duration: 0.25 });
            if (icon) gsap.to(icon, { scale: 1, rotate: 0, duration: 0.25, ease: 'power2.out' });
          });
        });
      }

      const chips = document.querySelectorAll('.chip-row > span');
      if (chips.length) {
        gsap.fromTo(chips,
          { opacity: 0, scale: 0.7, y: 6 },
          { opacity: 1, scale: 1, y: 0, duration: 0.45, stagger: 0.08, ease: 'back.out(2.2)', delay: 0.2 }
        );
      }

      const qrFrame = document.querySelector('.qr-scan-frame');
      if (qrFrame) {
        gsap.to(qrFrame, {
          scale: 1.04,
          duration: 1.8,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut',
          delay: 1.2
        });
      }

      const infoPanel = document.querySelector('.bg-signet-700');
      if (infoPanel) {
        gsap.fromTo(infoPanel,
          { opacity: 0, y: 18, scale: 0.97 },
          { opacity: 1, y: 0, scale: 1, duration: 0.55, ease: 'power3.out', delay: 0.15 }
        );
        const shieldIcons = infoPanel.querySelectorAll('img');
        if (shieldIcons.length) {
          gsap.to(shieldIcons, {
            rotate: 6,
            duration: 2.4,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
            transformOrigin: '50% 50%'
          });
        }
      }

      const appEl = document.getElementById('app-container');
      if (appEl && window.matchMedia('(hover: hover)').matches) {
        appEl.addEventListener('mousemove', (e) => {
          const rect = appEl.getBoundingClientRect();
          const px = (e.clientX - rect.left) / rect.width - 0.5;
          const py = (e.clientY - rect.top) / rect.height - 0.5;
          gsap.to(appEl, {
            rotationY: px * 1.5,
            rotationX: -py * 1.5,
            transformPerspective: 1000,
            duration: 0.6,
            ease: 'power2.out'
          });
        });
        appEl.addEventListener('mouseleave', () => {
          gsap.to(appEl, { rotationY: 0, rotationX: 0, duration: 0.6, ease: 'power2.out' });
        });
      }

      document.querySelectorAll('.deco-blob').forEach((blob, i) => {
        gsap.to(blob, {
          x: `+=${(i % 2 === 0 ? 1 : -1) * 22}`,
          y: `+=${(i % 2 === 0 ? -1 : 1) * 16}`,
          duration: 5 + i,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut',
          delay: i * 0.4
        });
      });

      const badges = document.querySelectorAll('.icon-badge');
      if (badges.length) {
        gsap.fromTo(badges,
          { opacity: 0, scale: 0.4, rotate: -12 },
          { opacity: 1, scale: 1, rotate: 0, duration: 0.5, stagger: 0.04, ease: 'back.out(1.9)', delay: 0.25 }
        );
      }

      document.querySelectorAll('.action-btn').forEach((btn) => {
        btn.addEventListener('mouseenter', () => gsap.to(btn, { y: -2, duration: 0.15, ease: 'power2.out' }));
        btn.addEventListener('mouseleave', () => gsap.to(btn, { y: 0, duration: 0.15, ease: 'power2.out' }));
      });
    }

    document.querySelectorAll('.tilt-card').forEach((card) => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const px = (e.clientX - rect.left) / rect.width - 0.5;
        const py = (e.clientY - rect.top) / rect.height - 0.5;
        card.style.transform = `perspective(500px) rotateX(${(-py * 8).toFixed(2)}deg) rotateY(${(px * 8).toFixed(2)}deg) translateY(-2px)`;
      });
      card.addEventListener('mouseleave', () => { card.style.transform = ''; });
    });

    const tooltipEl = document.getElementById('floating-tooltip');
    const tooltipText = document.getElementById('floating-tooltip-text');
    const tooltipArrow = document.getElementById('floating-tooltip-arrow');

    function showTooltip(referenceEl, text) {
      if (!window.FloatingUIDOM) return;
      tooltipText.textContent = text;
      tooltipEl.classList.remove('hidden');
      FloatingUIDOM.computePosition(referenceEl, tooltipEl, {
        placement: 'top',
        middleware: [
          FloatingUIDOM.offset(8),
          FloatingUIDOM.flip(),
          FloatingUIDOM.shift({ padding: 6 }),
          FloatingUIDOM.arrow({ element: tooltipArrow }),
        ],
      }).then(({ x, y, placement, middlewareData }) => {
        Object.assign(tooltipEl.style, { left: `${x}px`, top: `${y}px` });
        if (middlewareData.arrow) {
          const { x: ax, y: ay } = middlewareData.arrow;
          const staticSide = { top: 'bottom', bottom: 'top', left: 'right', right: 'left' }[placement.split('-')[0]];
          Object.assign(tooltipArrow.style, {
            left: ax != null ? `${ax}px` : '',
            top: ay != null ? `${ay}px` : '',
            [staticSide]: '-4px',
          });
        }
      });
    }

    function hideTooltip() { tooltipEl.classList.add('hidden'); }

    const qrTrigger = document.getElementById('qr-trigger');
    const qrModal = document.getElementById('qr-modal');
    const qrModalClose = document.getElementById('qr-modal-close');

    function openQrModal() {
      if (!qrModal) return;
      qrModal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }
    function closeQrModal() {
      if (!qrModal) return;
      qrModal.classList.remove('is-open');
      document.body.style.overflow = '';
    }

    if (qrTrigger) {
      qrTrigger.addEventListener('mouseenter', () => showTooltip(qrTrigger, 'Tap to zoom in'));
      qrTrigger.addEventListener('mouseleave', hideTooltip);
      qrTrigger.addEventListener('click', () => { hideTooltip(); openQrModal(); });
      qrTrigger.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); hideTooltip(); openQrModal(); }
      });
    }
    if (qrModalClose) qrModalClose.addEventListener('click', closeQrModal);
    if (qrModal) {
      qrModal.addEventListener('click', (e) => { if (e.target === qrModal) closeQrModal(); });
    }
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeQrModal(); });

    const copyBtn = document.getElementById('copy-id-btn');
    if (copyBtn) {
      copyBtn.addEventListener('click', () => {
        val = copyBtn.getAttribute('data-copy') || '';
        navigator.clipboard.writeText(val).then(() => {
          showTooltip(copyBtn, 'Copied!');
          setTimeout(hideTooltip, 1200);
        });
      });
      copyBtn.addEventListener('mouseenter', () => showTooltip(copyBtn, 'Copy ID'));
      copyBtn.addEventListener('mouseleave', hideTooltip);
    }

    const shareBtn = document.getElementById('share-btn');
    if (shareBtn) {
      shareBtn.execute = true;
      shareBtn.addEventListener('click', () => {
        const link = shareBtn.getAttribute('data-link') || window.location.href;

        if (navigator.share) {
          navigator.share({
            title: 'Certificate Verification',
            text: 'Check out this verified certificate:',
            url: link,
          }).catch(() => {
          });
        } else {
          navigator.clipboard.writeText(link).then(() => {
            showTooltip(shareBtn, 'Link copied!');
            setTimeout(hideTooltip, 1200);
          });
        }
      });
    }
  });
</script>

<?php include 'footer.php'; ?>