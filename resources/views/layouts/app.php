<?php
use App\Core\View;

$ann = $settings['announcement'] ?? [];
$annText = $t->pick($ann['text'] ?? '');
$showAnn = !empty($ann['enabled']) && $annText !== '';
?>
<!DOCTYPE html>
<html lang="<?= View::e($t->locale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($pageTitle ?? 'KindRed') ?></title>
<?php if (!empty($metaDesc)): ?>
    <meta name="description" content="<?= View::e($metaDesc) ?>">
<?php endif; ?>
    <meta name="theme-color" content="#3b040a">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Manrope:wght@400;500;600;700;800&family=Unbounded:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="/assets/css/abyss.css">
</head>
<body data-page="<?= View::e($activePage ?? '') ?>" class="<?= $showAnn ? 'has-announcement' : '' ?>">
    <!-- Blood-Crimson into Pitch-Black Abyss Backdrop -->
    <div class="abyss-backdrop" aria-hidden="true">
        <div class="abyss-gradient"></div>
        <div class="abyss-bloom"></div>
        <div class="abyss-vignette"></div>
    </div>

<?php if ($showAnn): ?>
    <div class="announcement-bar">
        <div class="container announcement-inner">
            <span class="announcement-tag">LIVE</span>
<?php if (!empty($ann['url'])): ?>
            <a href="<?= View::e($ann['url']) ?>" class="announcement-link">
                <span><?= View::e($annText) ?></span>
                <i class="fas fa-arrow-right"></i>
            </a>
<?php else: ?>
            <span><?= View::e($annText) ?></span>
<?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?= $view->partial('navbar', ['activePage' => $activePage ?? '']) ?>

    <main class="site-main">
<?= $content ?>
    </main>

<?= $view->partial('footer') ?>
<?= $view->partial('cookies') ?>

    <div class="toast" id="copyToast" role="status" aria-live="polite">
        <span class="toast-icon"><i class="fas fa-check"></i></span>
        <span id="copyToastText"><?= View::e($t->str('common.copied')) ?></span>
    </div>

    <script src="/assets/js/app.js" defer></script>
</body>
</html>
