<?php
$successMsg = flash('success');
$errorMsg = flash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'SimOra') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="<?= asset('css/simora.css') ?>" rel="stylesheet">
  <style>
    .auth-split { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }
    .auth-visual {
      background: linear-gradient(155deg, #2b184a 0%, #4b2d7f 55%, #6d4aff 100%);
      color: #fff; padding: 48px; display: flex; flex-direction: column; justify-content: space-between;
      position: relative; overflow: hidden;
    }
    .auth-visual::after {
      content: ''; position: absolute; width: 420px; height: 420px; border-radius: 50%;
      background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
      bottom: -120px; right: -100px; pointer-events: none;
    }
    .auth-form-pane {
      background: #faf9fc; display: flex; align-items: center; justify-content: center; padding: 32px 24px;
    }
    .auth-card { width: 100%; max-width: 440px; background: #fff; border-radius: 24px; padding: 36px; border: 1px solid #ece7f3; box-shadow: 0 20px 50px -20px rgba(43,24,74,0.14); }
    .auth-input { border-radius: 12px; padding: 11px 14px; border: 1px solid #e2dce9; background: #fcfbfe; font-size: 0.92rem; }
    .auth-input:focus { border-color: #5b3e96; box-shadow: 0 0 0 3px rgba(91,62,150,0.12); background: #fff; }
    @media (max-width: 991.98px) {
      .auth-split { grid-template-columns: 1fr; }
      .auth-visual { display: none; }
    }
  </style>
</head>
<body>
<div class="auth-split">
  <div class="auth-visual">
    <div>
      <a href="<?= url('/') ?>" class="d-inline-flex align-items-center gap-2 text-white">
        <i class="fa-solid fa-sparkles" style="color:#d6c5f5"></i>
        <span style="font-family:var(--sim-font-serif);font-size:1.6rem;letter-spacing:0.16em;font-weight:700;">SIMORA</span>
      </a>
    </div>
    <div class="my-auto py-4" style="max-width:440px;">
      <div class="text-uppercase small fw-semibold mb-2" style="letter-spacing:0.18em;color:#d6c5f5;">CURATED MARKETPLACE</div>
      <h1 style="font-family:var(--sim-font-serif);font-size:2.6rem;line-height:1.15;" class="mb-3">
        Discover Independent <span style="font-style:italic;color:#d6c5f5;">Luxury &amp; Style</span>
      </h1>
      <p class="mb-4" style="color:rgba(255,255,255,0.8);">
        Shop handpicked collections from verified studios or launch your own storefront on SimOra.
      </p>
      <div class="d-flex flex-column gap-2 small" style="color:rgba(255,255,255,0.85);">
        <div><i class="fa-solid fa-circle-check me-2" style="color:#d6c5f5"></i> Verified multi-vendor studios</div>
        <div><i class="fa-solid fa-circle-check me-2" style="color:#d6c5f5"></i> 30-day hassle-free returns</div>
        <div><i class="fa-solid fa-circle-check me-2" style="color:#d6c5f5"></i> Encrypted checkout &amp; order tracking</div>
      </div>
    </div>
    <div class="small" style="color:rgba(255,255,255,0.6);">&copy; <?= date('Y') ?> SimOra Marketplace</div>
  </div>

  <div class="auth-form-pane">
    <div class="auth-card">
      <div class="d-lg-none text-center mb-3">
        <a href="<?= url('/') ?>" style="font-family:var(--sim-font-serif);font-size:1.6rem;letter-spacing:0.15em;color:var(--sim-sidebar);font-weight:700;">SIMORA</a>
      </div>
      <?php if ($successMsg): ?>
        <div class="alert alert-success rounded-3 small"><?= e($successMsg) ?></div>
      <?php endif; ?>
      <?php if ($errorMsg): ?>
        <div class="alert alert-danger rounded-3 small"><?= e($errorMsg) ?></div>
      <?php endif; ?>
      <?= $content ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
