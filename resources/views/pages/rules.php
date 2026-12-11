<?php use App\Core\View; ?>
    <section class="page-wrap">
        <div class="container">
            <div class="page-head">
                <span class="section-eyebrow"><?= View::e($t->str('rules.eyebrow')) ?></span>
                <h1 class="page-title"><?= View::e($t->str('rules.title')) ?></h1>
                <p class="page-sub"><?= View::e($t->str('rules.subtitle')) ?></p>
            </div>
            <div class="realms-grid">
                <a href="/rules/vanilla" class="realm-card spotlight-card is-vanilla">
                    <div class="realm-ambient"></div>
                    <div class="realm-head"><div class="realm-icon"><i class="fas fa-leaf"></i></div><span class="realm-tag"><?= View::e($t->str('home.vanilla_tag')) ?></span></div>
                    <h3>Vanilla RPG</h3>
                    <p><?= View::e($t->str('home.vanilla_desc')) ?></p>
                    <span class="btn btn-ghost btn-sm"><?= View::e($t->str('rules.open_btn')) ?> <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="/rules/anarchy" class="realm-card spotlight-card is-anarchy">
                    <div class="realm-ambient"></div>
                    <div class="realm-head"><div class="realm-icon"><i class="fas fa-skull-crossbones"></i></div><span class="realm-tag"><?= View::e($t->str('home.anarchy_tag')) ?></span></div>
                    <h3>Anarchy</h3>
                    <p><?= View::e($t->str('home.anarchy_desc')) ?></p>
                    <span class="btn btn-ghost btn-sm"><?= View::e($t->str('rules.open_btn')) ?> <i class="fas fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>
