<?php use App\Core\View; ?>
    <section class="page-wrap">
        <div class="container">
            <div class="page-head">
                <span class="section-eyebrow"><?= View::e($t->str('vote.eyebrow')) ?></span>
                <h1 class="page-title"><?= View::e($t->str('vote.title')) ?></h1>
                <p class="page-sub"><?= View::e($t->str('vote.subtitle')) ?></p>
            </div>
            <div class="reward-banner">
                <div class="reward-icon"><i class="fas fa-coins"></i></div>
                <div>
                    <span class="reward-kicker"><?= View::e($t->str('vote.reward_label')) ?></span>
                    <h3><?= View::e($t->pick($votes['reward'] ?? '')) ?></h3>
                </div>
            </div>
            <div class="vote-grid">
<?php foreach (($votes['sites'] ?? []) as $idx => $siteItem): ?>
                <article class="vote-card spotlight-card">
                    <div class="vote-top"><div class="vote-icon"><i class="<?= View::e($siteItem['icon'] ?? 'fas fa-trophy') ?>"></i></div><span class="vote-num">#<?= $idx + 1 ?></span></div>
                    <h3><?= View::e($siteItem['title'] ?? '') ?></h3>
                    <p><?= View::e($t->pick($siteItem['desc'] ?? '')) ?></p>
                    <a href="<?= View::e($siteItem['url'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-full">
                        <span><?= View::e($t->str('common.vote_btn')) ?></span><i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                </article>
<?php endforeach; ?>
            </div>
        </div>
    </section>
