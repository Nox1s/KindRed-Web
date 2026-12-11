<?php
use App\Core\View;
$c              = $settings['contacts'] ?? [];
$promo          = $settings['promo'] ?? [];
$shopDefault    = (string)($c['shop'] ?? 'https://shop.kindredd.ru');
$anarchyRanks   = array_values(array_filter($ranks['anarchy'] ?? [], static fn($r) => empty($r['hidden'])));
$vanillaRanks   = array_values(array_filter($ranks['vanilla'] ?? [], static fn($r) => empty($r['hidden'])));
$vanillaEnabled = !empty($settings['vanilla_donate_enabled']) && count($vanillaRanks) > 0;
?>
    <section class="page-wrap">
        <div class="container">
            <div class="page-head">
                <span class="section-eyebrow"><?= View::e($t->str('donate.eyebrow')) ?></span>
                <h1 class="page-title"><?= View::e($t->str('donate.title')) ?></h1>
                <p class="page-sub"><?= View::e($t->str('donate.subtitle')) ?></p>
            </div>
<?php if (!empty($promo['enabled'])): ?>
            <div class="promo-ticket compact spotlight-card">
                <div class="promo-left">
                    <span class="promo-kicker"><i class="fas fa-bolt"></i> <?= View::e($t->str('common.promo_badge')) ?></span>
                    <h3><?= View::e($t->str('common.promo_off', ['discount' => (int)($promo['discount'] ?? 45)])) ?></h3>
                    <p><i class="fas fa-gift text-gold"></i> <?= View::e($t->pick($promo['bonus'] ?? '')) ?></p>
                </div>
                <div class="promo-stub">
                    <button type="button" class="coupon-btn mono" data-copy="<?= View::e($promo['code'] ?? 'Nox1S2602') ?>" data-copied-label="<?= View::e($t->str('common.copied')) ?>">
                        <span><?= View::e($promo['code'] ?? 'Nox1S2602') ?></span><i class="fas fa-copy"></i>
                    </button>
                    <small><?= View::e($t->str('common.promo_hint')) ?></small>
                </div>
            </div>
<?php endif; ?>
            <div class="mode-switcher" role="tablist">
                <button type="button" class="switch-tab is-active" data-tab-target="anarchy"><i class="fas fa-skull-crossbones"></i> <?= View::e($t->str('donate.tab_anarchy')) ?></button>
                <button type="button" class="switch-tab is-vanilla" data-tab-target="vanilla"><i class="fas fa-leaf"></i> <?= View::e($t->str('donate.tab_vanilla')) ?></button>
            </div>

            <div class="tab-pane is-active" data-tab-panel="anarchy">
                <div class="ranks-grid">
<?php foreach ($anarchyRanks as $tier):
    $perks = $t->pickList($tier['perks'] ?? []);
    $buyUrl = !empty($tier['shop_url']) ? $tier['shop_url'] : $shopDefault;
?>
                    <article class="rank-card<?= !empty($tier['featured']) ? ' is-featured' : '' ?>" style="--rank-color: <?= View::e($tier['color'] ?? '#dc2626') ?>">
<?php if (!empty($tier['featured'])): ?>
                        <div class="rank-ribbon"><i class="fas fa-star"></i> <?= View::e($t->str('common.popular')) ?></div>
<?php endif; ?>
                        <div class="rank-head">
                            <div class="rank-emblem"><i class="<?= View::e($tier['icon'] ?? 'fas fa-crown') ?>"></i></div>
                            <h3 class="rank-title"><?= View::e($tier['name']) ?></h3>
                        </div>
                        <div class="rank-pricing">
<?php if (!empty($tier['old'])): ?><span class="price-old"><?= View::e($tier['old']) ?></span><?php endif; ?>
                            <span class="price-now"><?= View::e($tier['price']) ?></span>
<?php if (!empty($promo['enabled']) && !empty($tier['old'])): ?><span class="price-badge">-<?= (int)($promo['discount'] ?? 45) ?>%</span><?php endif; ?>
                        </div>
                        <div class="rank-duration"><?= View::e($t->str('common.forever')) ?></div>
                        <ul class="rank-perks">
<?php foreach ($perks as $perk): ?>
                            <li><i class="fas fa-check"></i> <span><?= View::e($perk) ?></span></li>
<?php endforeach; ?>
                        </ul>
                        <a href="<?= View::e($buyUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-rank">
                            <i class="fas fa-cart-shopping"></i> <?= View::e($t->str('common.buy')) ?>
                        </a>
                    </article>
<?php endforeach; ?>
                </div>
            </div>

            <div class="tab-pane" data-tab-panel="vanilla">
<?php if ($vanillaEnabled): ?>
                <div class="ranks-grid">
<?php foreach ($vanillaRanks as $tier):
    $perks = $t->pickList($tier['perks'] ?? []);
    $buyUrl = !empty($tier['shop_url']) ? $tier['shop_url'] : $shopDefault;
?>
                    <article class="rank-card<?= !empty($tier['featured']) ? ' is-featured' : '' ?>" style="--rank-color: <?= View::e($tier['color'] ?? '#10b981') ?>">
                        <div class="rank-head"><div class="rank-emblem"><i class="<?= View::e($tier['icon'] ?? 'fas fa-leaf') ?>"></i></div><h3 class="rank-title"><?= View::e($tier['name']) ?></h3></div>
                        <div class="rank-pricing">
<?php if (!empty($tier['old'])): ?><span class="price-old"><?= View::e($tier['old']) ?></span><?php endif; ?>
                            <span class="price-now"><?= View::e($tier['price']) ?></span>
                        </div>
                        <div class="rank-duration"><?= View::e($t->str('common.forever')) ?></div>
                        <ul class="rank-perks"><?php foreach ($perks as $perk): ?><li><i class="fas fa-check"></i> <span><?= View::e($perk) ?></span></li><?php endforeach; ?></ul>
                        <a href="<?= View::e($buyUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-rank"><i class="fas fa-cart-shopping"></i> <?= View::e($t->str('common.buy')) ?></a>
                    </article>
<?php endforeach; ?>
                </div>
<?php else: ?>
                <div class="empty-showcase">
                    <div class="empty-icon"><i class="fas fa-seedling"></i></div>
                    <h3><?= View::e($t->str('donate.coming_title')) ?></h3>
                    <p><?= View::e($t->str('donate.coming_text')) ?></p>
                    <div class="hero-cta-row">
                        <a href="<?= View::e($c['discord'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary"><i class="fab fa-discord"></i> Discord</a>
                        <a href="<?= View::e($c['telegram'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost"><i class="fab fa-telegram"></i> Telegram</a>
                    </div>
                </div>
<?php endif; ?>
            </div>
        </div>
    </section>
