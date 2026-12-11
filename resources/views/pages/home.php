<?php
use App\Core\View;

$c     = $settings['contacts'] ?? [];
$promo = $settings['promo'] ?? [];
$ip    = (string)($settings['ip'] ?? 'kindred.imba.land');
$ver   = (string)($settings['version'] ?? '1.21.X');
?>
    <canvas id="emberCanvas" aria-hidden="true"></canvas>

    <!-- SPLIT HERO -->
    <section class="hero-stage">
        <div class="container hero-split">
            <div class="hero-copy" data-reveal>
                <div class="hero-tag">
                    <span class="tag-dot"></span>
                    <span><?= View::e($t->str('home.eyebrow')) ?></span>
                    <span class="tag-ver mono"><?= View::e($ver) ?></span>
                </div>

                <h1 class="display-title">KIND<span class="blood-text">RED</span></h1>

                <p class="hero-lead"><?= View::e($t->str('home.desc')) ?></p>

                <div class="hero-actions">
                    <button type="button" class="btn btn-lg btn-primary" data-copy="<?= View::e($ip) ?>" data-copied-label="<?= View::e($t->str('common.copied')) ?>">
                        <i class="fas fa-play"></i>
                        <span class="mono"><?= View::e($ip) ?></span>
                        <i class="fas fa-copy btn-sub-icon"></i>
                    </button>
                    <a href="/donate" class="btn btn-lg btn-gold">
                        <i class="fas fa-gem"></i>
                        <span><?= View::e($t->str('home.cta_store')) ?></span>
                    </a>
                </div>

                <div class="hero-micro-links">
                    <a href="#realms"><i class="fas fa-compass"></i> <?= View::e($t->str('home.modes_title')) ?></a>
                    <span class="dot-sep">·</span>
                    <a href="/rules"><i class="fas fa-scroll"></i> <?= View::e($t->str('nav.rules')) ?></a>
                    <span class="dot-sep">·</span>
                    <a href="/help"><i class="fas fa-circle-question"></i> <?= View::e($t->str('nav.help')) ?></a>
                </div>
            </div>

            <!-- Live Command Deck -->
            <div class="deck-card spotlight-card" id="telemetryGrid" data-reveal
                 data-online-label="<?= View::e($t->str('common.online')) ?>"
                 data-offline-label="<?= View::e($t->str('common.offline')) ?>">
                <div class="deck-head">
                    <div class="deck-status-pill">
                        <span class="pulse-dot" data-nav-dot></span>
                        <span id="statStatus">--</span>
                    </div>
                    <span class="deck-proto mono">TCP · SLP</span>
                </div>

                <div class="deck-hero-stat">
                    <span class="deck-label"><?= View::e($t->str('common.players')) ?></span>
                    <div class="deck-big-num mono" id="statPlayers">-- / --</div>
                    <div class="deck-bar"><div class="deck-bar-fill" id="statFillBar"></div></div>
                </div>

                <div class="deck-metrics">
                    <div class="deck-metric">
                        <span class="deck-label"><?= View::e($t->str('common.ping')) ?></span>
                        <strong class="mono" id="statPing">-- ms</strong>
                    </div>
                    <div class="deck-metric">
                        <span class="deck-label"><?= View::e($t->str('common.version')) ?></span>
                        <strong class="mono" id="statVersion"><?= View::e($ver) ?></strong>
                    </div>
                </div>

                <div class="deck-realms-mini">
                    <a href="/rules/vanilla" class="mini-realm is-v"><i class="fas fa-leaf"></i><span>Vanilla RPG</span><i class="fas fa-chevron-right"></i></a>
                    <a href="/rules/anarchy" class="mini-realm is-a"><i class="fas fa-skull-crossbones"></i><span>Anarchy</span><i class="fas fa-chevron-right"></i></a>
                </div>

<?php if (!empty($promo['enabled'])): ?>
                <button type="button" class="deck-promo-strip" data-copy="<?= View::e($promo['code'] ?? 'Nox1S2602') ?>" data-copied-label="<?= View::e($t->str('common.copied')) ?>">
                    <span class="deck-promo-badge">-<?= (int)($promo['discount'] ?? 45) ?>%</span>
                    <span class="mono"><?= View::e($promo['code'] ?? 'Nox1S2602') ?></span>
                    <i class="fas fa-copy"></i>
                </button>
<?php endif; ?>
            </div>
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="marquee-wrap" aria-hidden="true">
        <div class="marquee-track">
            <span>VANILLA RPG</span><i>✦</i><span>NO PAY-TO-WIN</span><i>✦</i><span>ANARCHY 24/7</span><i>✦</i>
            <span><?= View::e(strtoupper($ip)) ?></span><i>✦</i><span>PROMO <?= View::e($promo['code'] ?? 'NOX1S2602') ?> (-<?= (int)($promo['discount'] ?? 45) ?>%)</span><i>✦</i>
            <span>VANILLA RPG</span><i>✦</i><span>NO PAY-TO-WIN</span><i>✦</i><span>ANARCHY 24/7</span><i>✦</i>
            <span><?= View::e(strtoupper($ip)) ?></span><i>✦</i><span>PROMO <?= View::e($promo['code'] ?? 'NOX1S2602') ?> (-<?= (int)($promo['discount'] ?? 45) ?>%)</span><i>✦</i>
        </div>
    </div>

    <!-- REALMS -->
    <section class="section" id="realms">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="section-eyebrow"><?= View::e($t->str('home.modes_eyebrow')) ?></span>
                <h2 class="section-title"><?= View::e($t->str('home.modes_title')) ?></h2>
                <p class="section-sub"><?= View::e($t->str('home.modes_sub')) ?></p>
            </div>

            <div class="realms-grid">
                <article class="realm-card spotlight-card is-vanilla" data-reveal>
                    <div class="realm-ambient"></div>
                    <div class="realm-head">
                        <div class="realm-icon"><i class="fas fa-leaf"></i></div>
                        <span class="realm-tag"><?= View::e($t->str('home.vanilla_tag')) ?></span>
                    </div>
                    <h3>Vanilla RPG</h3>
                    <p><?= View::e($t->str('home.vanilla_desc')) ?></p>
                    <div class="chip-list">
<?php foreach ($t->pickList(['ru' => ['Квесты и Лор', 'Кланы', 'Экономика', 'Без грифа'], 'en' => ['Quests & Lore', 'Clans', 'Economy', 'No Grief']]) as $chip): ?>
                        <span class="chip"><i class="fas fa-check text-emerald"></i> <?= View::e($chip) ?></span>
<?php endforeach; ?>
                    </div>
                    <div class="realm-footer">
                        <a href="/rules/vanilla" class="btn btn-ghost btn-sm"><i class="fas fa-scroll"></i> <?= View::e($t->str('home.mode_rules_btn')) ?></a>
                    </div>
                </article>

                <article class="realm-card spotlight-card is-anarchy" data-reveal>
                    <div class="realm-ambient"></div>
                    <div class="realm-head">
                        <div class="realm-icon"><i class="fas fa-skull-crossbones"></i></div>
                        <span class="realm-tag"><?= View::e($t->str('home.anarchy_tag')) ?></span>
                    </div>
                    <h3>Anarchy</h3>
                    <p><?= View::e($t->str('home.anarchy_desc')) ?></p>
                    <div class="chip-list">
<?php foreach ($t->pickList(['ru' => ['Без правил', 'PvP 24/7', 'Рейды баз', 'Полная свобода'], 'en' => ['No Rules', '24/7 PvP', 'Base Raiding', 'Total Freedom']]) as $chip): ?>
                        <span class="chip"><i class="fas fa-fire text-crimson"></i> <?= View::e($chip) ?></span>
<?php endforeach; ?>
                    </div>
                    <div class="realm-footer">
                        <a href="/rules/anarchy" class="btn btn-ghost btn-sm"><i class="fas fa-scroll"></i> <?= View::e($t->str('home.mode_rules_btn')) ?></a>
                        <a href="/donate#anarchy" class="btn btn-gold btn-sm"><i class="fas fa-gem"></i> <?= View::e($t->str('nav.donate')) ?></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

<?php if (!empty($promo['enabled'])): ?>
    <section class="section">
        <div class="container" data-reveal>
            <div class="promo-ticket spotlight-card">
                <div class="promo-left">
                    <span class="promo-kicker"><i class="fas fa-bolt"></i> <?= View::e($t->str('common.promo_badge')) ?></span>
                    <h3><?= View::e($t->str('common.promo_off', ['discount' => (int)($promo['discount'] ?? 45)])) ?></h3>
                    <p><i class="fas fa-gift text-gold"></i> <?= View::e($t->pick($promo['bonus'] ?? '')) ?></p>
                </div>
                <div class="promo-stub">
                    <button type="button" class="coupon-btn mono" data-copy="<?= View::e($promo['code'] ?? 'Nox1S2602') ?>" data-copied-label="<?= View::e($t->str('common.copied')) ?>">
                        <span><?= View::e($promo['code'] ?? 'Nox1S2602') ?></span>
                        <i class="fas fa-copy"></i>
                    </button>
                    <small><?= View::e($t->str('common.promo_hint')) ?></small>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

    <!-- ECOSYSTEM -->
    <section class="section">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="section-eyebrow"><?= View::e($t->str('home.community_eyebrow')) ?></span>
                <h2 class="section-title"><?= View::e($t->str('home.community_title')) ?></h2>
                <p class="section-sub"><?= View::e($t->str('home.community_sub')) ?></p>
            </div>
            <div class="hub-grid">
                <a href="<?= View::e($c['discord'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="hub-card spotlight-card is-discord" data-reveal>
                    <div class="hub-icon"><i class="fab fa-discord"></i></div>
                    <div class="hub-body"><h4>Discord</h4><span>Voice & Tickets</span></div>
                    <i class="fas fa-arrow-up-right-from-square hub-ext"></i>
                </a>
                <a href="<?= View::e($c['telegram'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="hub-card spotlight-card is-telegram" data-reveal>
                    <div class="hub-icon"><i class="fab fa-telegram"></i></div>
                    <div class="hub-body"><h4>Telegram</h4><span>Devblog & Alerts</span></div>
                    <i class="fas fa-arrow-up-right-from-square hub-ext"></i>
                </a>
                <a href="<?= View::e($c['vk'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="hub-card spotlight-card is-vk" data-reveal>
                    <div class="hub-icon"><i class="fab fa-vk"></i></div>
                    <div class="hub-body"><h4>VKontakte</h4><span>News & Events</span></div>
                    <i class="fas fa-arrow-up-right-from-square hub-ext"></i>
                </a>
                <a href="<?= View::e($c['shop'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="hub-card spotlight-card is-gold" data-reveal>
                    <div class="hub-icon"><i class="fas fa-bag-shopping"></i></div>
                    <div class="hub-body"><h4><?= View::e($t->str('footer.store')) ?></h4><span>shop.kindredd.ru</span></div>
                    <i class="fas fa-arrow-up-right-from-square hub-ext"></i>
                </a>
            </div>
        </div>
    </section>
