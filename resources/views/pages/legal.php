<?php use App\Core\View; ?>
    <section class="page-wrap">
        <div class="container narrow-container">
            <div class="page-head">
                <h1 class="page-title"><?= View::e($t->pick($doc['title'] ?? '')) ?></h1>
                <p class="page-sub"><?= View::e($t->pick($doc['subtitle'] ?? '')) ?></p>
                <span class="doc-date"><?= View::e($t->pick($doc['updated'] ?? '')) ?></span>
            </div>
<?php foreach (($doc['blocks'] ?? []) as $block): ?>
            <article class="doc-panel">
                <h2><i class="<?= View::e($block['icon'] ?? 'fas fa-file-lines') ?>"></i> <?= View::e($t->pick($block['title'] ?? '')) ?></h2>
<?php if (!empty($block['text'])): ?><p class="doc-paragraph"><?= View::e($t->pick($block['text'])) ?></p><?php endif; ?>
<?php $list = $t->pickList($block['list'] ?? []); if ($list): ?>
                <ul class="doc-bullets"><?php foreach ($list as $li): ?><li><?= View::e($li) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
            </article>
<?php endforeach; ?>
        </div>
    </section>
