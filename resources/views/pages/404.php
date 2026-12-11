<?php use App\Core\View; ?>
<!DOCTYPE html>
<html lang="<?= View::e($t->locale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — KindRed</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700&family=Unbounded:wght@800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="/assets/css/abyss.css">
</head>
<body>
    <div class="abyss-backdrop" aria-hidden="true"><div class="abyss-gradient"></div><div class="abyss-vignette"></div></div>
    <main class="error-screen">
        <div class="error-num">404</div>
        <h1><?= View::e($t->str('e404.title')) ?></h1>
        <p><?= View::e($t->str('e404.desc')) ?></p>
        <p class="error-timer"><?= str_replace(':sec', '<span id="timer404">5</span>', View::e($t->str('e404.timer'))) ?></p>
        <a href="/" class="btn btn-primary"><i class="fas fa-house"></i> <?= View::e($t->str('e404.btn')) ?></a>
    </main>
    <script src="/assets/js/app.js" defer></script>
</body>
</html>
