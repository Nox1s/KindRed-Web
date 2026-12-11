<?php
use App\Core\View;

$c  = $settings['contacts'] ?? [];
$ip = (string)($settings['ip'] ?? 'kindred.imba.land');
?>
    <footer class="site-footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="/" class="brand-logo">
                        <span class="brand-mark"><i class="fas fa-crown"></i></span>
                        <span class="brand-name">KIND<span>RED</span></span>
                    </a>
                    <p class="footer-desc"><?= View::e($t->str('footer.desc')) ?></p>
                    <button type="button" class="footer-ip-btn" data-copy="<?= View::e($ip) ?>" data-copied-label="<?= View::e($t->str('common.copied')) ?>">
                        <i class="fas fa-terminal text-crimson"></i>
                        <span class="mono"><?= View::e($ip) ?></span>
                        <i class="fas fa-copy"></i>
                    </button>
                </div>

                <div class="footer-col">
                    <h4><?= View::e($t->str('footer.nav_title')) ?></h4>
                    <ul>
                        <li><a href="/"><?= View::e($t->str('nav.home')) ?></a></li>
                        <li><a href="/donate"><?= View::e($t->str('nav.donate')) ?></a></li>
                        <li><a href="/vote"><?= View::e($t->str('nav.vote')) ?></a></li>
                        <li><a href="/help"><?= View::e($t->str('nav.help')) ?></a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4><?= View::e($t->str('footer.modes_title')) ?></h4>
                    <ul>
                        <li><a href="/rules/vanilla"><i class="fas fa-leaf text-emerald"></i> Vanilla RPG</a></li>
                        <li><a href="/rules/anarchy"><i class="fas fa-skull-crossbones text-crimson"></i> Anarchy</a></li>
                        <li><a href="/donate#anarchy"><i class="fas fa-gem text-gold"></i> <?= View::e($t->str('donate.tab_anarchy')) ?></a></li>
                        <li><a href="/links"><i class="fas fa-compass"></i> <?= View::e($t->str('nav.links')) ?></a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4><?= View::e($t->str('footer.social_title')) ?></h4>
                    <ul>
                        <li><a href="<?= View::e($c['discord'] ?? '#') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-discord"></i> Discord</a></li>
                        <li><a href="<?= View::e($c['telegram'] ?? '#') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-telegram"></i> Telegram</a></li>
                        <li><a href="<?= View::e($c['vk'] ?? '#') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-vk"></i> VKontakte</a></li>
                        <li><a href="mailto:<?= View::e($c['email'] ?? '') ?>"><i class="fas fa-envelope"></i> Email</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4><?= View::e($t->str('footer.legal_title')) ?></h4>
                    <ul>
                        <li><a href="<?= View::e($c['shop'] ?? '#') ?>" target="_blank" rel="noopener noreferrer"><i class="fas fa-bag-shopping"></i> <?= View::e($t->str('footer.store')) ?></a></li>
                        <li><a href="/privacy"><i class="fas fa-shield-halved"></i> <?= View::e($t->str('footer.privacy')) ?></a></li>
                        <li><a href="/terms"><i class="fas fa-file-contract"></i> <?= View::e($t->str('footer.terms')) ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <strong>KindRed</strong>. <?= View::e($t->str('footer.rights')) ?></p>
                <p><?= View::e($t->str('footer.disclaimer')) ?></p>
            </div>
        </div>
    </footer>
