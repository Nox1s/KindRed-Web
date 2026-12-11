<?php
use App\Core\View;

$lang = $t->locale();
$path = $req->path();
$ip   = (string)($settings['ip'] ?? 'kindred.imba.land');
?>
    <header class="floating-header">
        <div class="container">
            <div class="nav-island">
                <a href="/" class="brand-logo">
                    <span class="brand-mark"><i class="fas fa-crown"></i></span>
                    <span class="brand-name">KIND<span>RED</span></span>
                </a>

                <nav class="desktop-nav" aria-label="Primary">
                    <ul class="nav-list">
<?php foreach (($settings['nav'] ?? []) as $item):
    $cls = ['nav-link'];
    if (!empty($item['accent'])) $cls[] = 'is-gold';
    if (($item['id'] ?? '') === ($activePage ?? '')) $cls[] = 'is-active';
?>
                        <li>
                            <a href="<?= View::e($item['href']) ?>" class="<?= implode(' ', $cls) ?>">
                                <i class="<?= View::e($item['icon']) ?>"></i>
                                <span><?= View::e($t->str($item['key'])) ?></span>
                            </a>
                        </li>
<?php endforeach; ?>
                    </ul>
                </nav>

                <div class="nav-right">
                    <button type="button" class="live-chip" data-copy="<?= View::e($ip) ?>" data-copied-label="<?= View::e($t->str('common.copied')) ?>" title="<?= View::e($t->str('common.copy')) ?>">
                        <span class="pulse-dot" data-nav-dot></span>
                        <span class="mono" data-nav-online>--</span>
                        <span class="live-ip mono"><?= View::e($ip) ?></span>
                    </button>

                    <div class="lang-switch" role="group" aria-label="Language">
                        <a href="<?= View::e($path) ?>?lang=ru" class="<?= $lang === 'ru' ? 'active' : '' ?>">RU</a>
                        <a href="<?= View::e($path) ?>?lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
                    </div>

                    <button type="button" class="burger-btn" data-nav-toggle aria-expanded="false" aria-controls="mobileDrawer" aria-label="Menu">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="mobile-drawer" id="mobileDrawer">
        <div class="drawer-inner">
<?php foreach (($settings['nav'] ?? []) as $item):
    $cls = ['drawer-link'];
    if (!empty($item['accent'])) $cls[] = 'is-gold';
    if (($item['id'] ?? '') === ($activePage ?? '')) $cls[] = 'is-active';
?>
            <a href="<?= View::e($item['href']) ?>" class="<?= implode(' ', $cls) ?>">
                <i class="<?= View::e($item['icon']) ?>"></i>
                <span><?= View::e($t->str($item['key'])) ?></span>
            </a>
<?php endforeach; ?>
        </div>
    </div>
