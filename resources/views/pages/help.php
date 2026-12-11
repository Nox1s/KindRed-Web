<?php use App\Core\View; $c = $settings['contacts'] ?? []; ?>
    <section class="page-wrap">
        <div class="container narrow-container">
            <div class="page-head">
                <span class="section-eyebrow"><?= View::e($t->str('help.eyebrow')) ?></span>
                <h1 class="page-title"><?= View::e($t->str('help.title')) ?></h1>
                <p class="page-sub"><?= View::e($t->str('help.subtitle')) ?></p>
            </div>
            <div class="faq-search-bar">
                <i class="fas fa-magnifying-glass"></i>
                <input type="search" id="faqSearch" placeholder="<?= View::e($t->str('help.search')) ?>" aria-label="<?= View::e($t->str('help.search')) ?>">
                <button type="button" id="faqClear" class="faq-clear" aria-label="Clear"><i class="fas fa-xmark"></i></button>
            </div>
            <div class="faq-filter-row">
                <button type="button" class="filter-chip is-active" data-faq-cat="all"><i class="fas fa-layer-group"></i> <?= View::e($t->str('help.all')) ?></button>
<?php foreach ($faq as $catKey => $cat): ?>
                <button type="button" class="filter-chip" data-faq-cat="<?= View::e($catKey) ?>"><i class="<?= View::e($cat['icon'] ?? 'fas fa-folder') ?>"></i> <?= View::e($t->pick($cat['title'] ?? $catKey)) ?></button>
<?php endforeach; ?>
            </div>
            <div id="faqRoot">
<?php foreach ($faq as $catKey => $cat): ?>
                <div class="faq-group" data-category="<?= View::e($catKey) ?>">
                    <h2 class="faq-group-title"><i class="<?= View::e($cat['icon'] ?? 'fas fa-folder') ?>"></i><span><?= View::e($t->pick($cat['title'] ?? $catKey)) ?></span></h2>
<?php foreach (($cat['items'] ?? []) as $item): ?>
                    <div class="faq-card">
                        <button type="button" class="faq-trigger" data-faq-toggle aria-expanded="false">
                            <span><?= View::e($t->pick($item['q'] ?? '')) ?></span>
                            <span class="faq-chevron"><i class="fas fa-chevron-down"></i></span>
                        </button>
                        <div class="faq-collapse"><div class="faq-collapse-inner"><p><?= View::e($t->pick($item['a'] ?? '')) ?></p></div></div>
                    </div>
<?php endforeach; ?>
                </div>
<?php endforeach; ?>
                <div class="empty-showcase" id="faqEmpty" hidden>
                    <div class="empty-icon"><i class="fas fa-magnifying-glass"></i></div>
                    <h3><?= View::e($t->str('help.empty_title')) ?></h3>
                    <p><?= View::e($t->str('help.empty_sub')) ?></p>
                </div>
            </div>
            <div class="support-banner">
                <div><h3><?= View::e($t->str('help.cta_title')) ?></h3><p><?= View::e($t->str('help.cta_sub')) ?></p></div>
                <div class="hero-cta-row">
                    <a href="<?= View::e($c['discord'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm"><i class="fab fa-discord"></i> Discord</a>
                    <a href="<?= View::e($c['telegram'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm"><i class="fab fa-telegram"></i> Telegram</a>
                </div>
            </div>
        </div>
    </section>
