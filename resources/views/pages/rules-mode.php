<?php
use App\Core\View;
$isVanilla = ($mode ?? '') === 'vanilla';
$sections  = $ruleData['sections'] ?? [];
?>
    <section class="page-wrap">
        <div class="container narrow-container">
            <a href="/rules" class="back-pill"><i class="fas fa-arrow-left"></i> <?= View::e($t->str('common.back_modes')) ?></a>
            <div class="page-head">
                <span class="mode-tag <?= $isVanilla ? 'is-vanilla' : 'is-anarchy' ?>">
                    <i class="fas <?= $isVanilla ? 'fa-leaf' : 'fa-skull-crossbones' ?>"></i> <?= $isVanilla ? 'Vanilla RPG' : 'Anarchy' ?>
                </span>
                <h1 class="page-title"><?= View::e($t->pick($ruleData['title'] ?? '')) ?></h1>
                <p class="page-sub"><?= View::e($t->pick($ruleData['subtitle'] ?? '')) ?></p>
            </div>
<?php if (!empty($ruleData['hero'])): ?>
            <div class="anarchy-banner">
                <h2><i class="fas fa-fire"></i> <?= View::e($t->pick($ruleData['hero']['title'] ?? '')) ?></h2>
                <p><?= View::e($t->pick($ruleData['hero']['desc'] ?? '')) ?></p>
                <span class="anarchy-stamp"><?= View::e($ruleData['hero']['stamp'] ?? 'NO RULES') ?></span>
            </div>
<?php endif; ?>
<?php if (count($sections) > 1): ?>
            <div class="anchor-pills">
<?php foreach ($sections as $secId => $sec): ?>
                <a href="#<?= View::e($secId) ?>"><?= View::e($t->pick($sec['nav'] ?? $secId)) ?></a>
<?php endforeach; ?>
            </div>
<?php endif; ?>
<?php foreach ($sections as $secId => $sec): ?>
            <article class="doc-panel" id="<?= View::e($secId) ?>">
                <h2><i class="<?= View::e($sec['icon'] ?? 'fas fa-shield') ?>"></i> <?= View::e($t->pick($sec['title'] ?? '')) ?></h2>
                <ul class="rule-list">
<?php foreach (($sec['items'] ?? []) as $idx => $item):
    $punish = $t->pick($item['punish'] ?? '');
?>
                    <li>
                        <span class="rule-num"><?= $idx + 1 ?>.</span>
                        <div class="rule-body">
                            <p><?= View::e($t->pick($item['text'] ?? '')) ?></p>
<?php if ($punish !== ''): ?>
                            <span class="punish-tag is-<?= View::e($item['type'] ?? 'ban') ?>"><?= View::e($punish) ?></span>
<?php endif; ?>
                        </div>
                    </li>
<?php endforeach; ?>
                </ul>
            </article>
<?php endforeach; ?>
<?php if (!empty($ruleData['warning'])): ?>
            <div class="notice-box"><i class="fas fa-triangle-exclamation"></i><p><?= View::e($t->pick($ruleData['warning'])) ?></p></div>
<?php endif; ?>
        </div>
    </section>
