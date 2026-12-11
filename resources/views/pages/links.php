<?php
use App\Core\View;
$c = $settings['contacts'] ?? [];
$cards = [
    ['key' => 'discord',  'href' => $c['discord'] ?? '#',  'icon' => 'fab fa-discord',       'cls' => 'is-discord',  'ext' => true],
    ['key' => 'telegram', 'href' => $c['telegram'] ?? '#', 'icon' => 'fab fa-telegram',      'cls' => 'is-telegram', 'ext' => true],
    ['key' => 'vk',       'href' => $c['vk'] ?? '#',       'icon' => 'fab fa-vk',            'cls' => 'is-vk',       'ext' => true],
    ['key' => 'shop',     'href' => $c['shop'] ?? '#',     'icon' => 'fas fa-bag-shopping',  'cls' => 'is-gold',     'ext' => true],
    ['key' => 'vote',     'href' => '/vote',               'icon' => 'fas fa-thumbs-up',     'cls' => 'is-emerald',  'ext' => false],
    ['key' => 'help',     'href' => '/help',               'icon' => 'fas fa-circle-question','cls' => 'is-crimson', 'ext' => false],
];
?>
    <section class="page-wrap">
        <div class="container">
            <div class="page-head">
                <span class="section-eyebrow"><?= View::e($t->str('links.eyebrow')) ?></span>
                <h1 class="page-title"><?= View::e($t->str('links.title')) ?></h1>
                <p class="page-sub"><?= View::e($t->str('links.subtitle')) ?></p>
            </div>
            <div class="links-bento">
<?php foreach ($cards as $card): ?>
                <a href="<?= View::e($card['href']) ?>"<?= $card['ext'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?> class="bento-link spotlight-card <?= View::e($card['cls']) ?>">
                    <div class="bento-icon"><i class="<?= View::e($card['icon']) ?>"></i></div>
                    <div class="bento-content">
                        <h3><?= View::e($t->str('links.cards.' . $card['key'] . '.0')) ?></h3>
                        <p><?= View::e($t->str('links.cards.' . $card['key'] . '.1')) ?></p>
                    </div>
                    <i class="fas fa-arrow-right bento-arrow"></i>
                </a>
<?php endforeach; ?>
            </div>
            <div class="support-banner">
                <div>
                    <h3><i class="fas fa-headset text-crimson"></i> <?= View::e($t->str('links.contact_title')) ?></h3>
                    <p><?= View::e($t->str('links.contact_sub')) ?></p>
                </div>
                <a href="mailto:<?= View::e($c['email'] ?? '') ?>" class="btn btn-ghost mono"><i class="fas fa-envelope"></i> <?= View::e($c['email'] ?? '') ?></a>
            </div>
        </div>
    </section>
