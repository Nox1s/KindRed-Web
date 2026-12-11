<?php
use App\Core\View;
$tab = (string)($activeTab ?? 'overview');
$ann = $settings['announcement'] ?? [];
$pr  = $settings['promo'] ?? [];
$cnt = $settings['contacts'] ?? [];
$st  = $serverStatus ?? ['online' => false, 'players' => ['online' => 0, 'max' => 0]];
$faqCount = 0;
foreach (($faq ?? []) as $cData) { $faqCount += count($cData['items'] ?? []); }
?>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <span class="auth-emblem"><i class="fas fa-crown"></i></span>
            <div><strong>KIND<span>RED</span></strong><small>Blood Abyss Panel</small></div>
        </div>
        <nav class="sidebar-nav">
            <button type="button" class="side-link <?= $tab === 'overview' ? 'active' : '' ?>" data-admin-tab="overview"><i class="fas fa-gauge-high"></i> Обзор и Статус</button>
            <button type="button" class="side-link <?= $tab === 'settings' ? 'active' : '' ?>" data-admin-tab="settings"><i class="fas fa-sliders"></i> Настройки и Промо</button>
            <button type="button" class="side-link <?= $tab === 'ranks-anarchy' ? 'active' : '' ?>" data-admin-tab="ranks-anarchy"><i class="fas fa-skull-crossbones"></i> Донат: Anarchy <span class="side-count"><?= count($ranks['anarchy'] ?? []) ?></span></button>
            <button type="button" class="side-link <?= $tab === 'ranks-vanilla' ? 'active' : '' ?>" data-admin-tab="ranks-vanilla"><i class="fas fa-leaf"></i> Донат: Vanilla <span class="side-count"><?= count($ranks['vanilla'] ?? []) ?></span></button>
            <button type="button" class="side-link <?= $tab === 'faq' ? 'active' : '' ?>" data-admin-tab="faq"><i class="fas fa-circle-question"></i> База FAQ <span class="side-count"><?= $faqCount ?></span></button>
            <button type="button" class="side-link <?= $tab === 'votes' ? 'active' : '' ?>" data-admin-tab="votes"><i class="fas fa-trophy"></i> Мониторинги <span class="side-count"><?= count($votes['sites'] ?? []) ?></span></button>
            <button type="button" class="side-link <?= $tab === 'security' ? 'active' : '' ?>" data-admin-tab="security"><i class="fas fa-shield-halved"></i> Безопасность</button>
        </nav>
        <div class="sidebar-footer">
            <a href="/" target="_blank" class="btn-admin btn-ghost full"><i class="fas fa-up-right-from-square"></i> Открыть сайт</a>
            <form method="post" action="/admin/logout"><input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>"><button type="submit" class="btn-admin btn-danger-ghost full"><i class="fas fa-power-off"></i> Выйти (<?= View::e($adminUser) ?>)</button></form>
        </div>
    </aside>

    <div class="admin-main">
<?php if (!empty($flashSuccess)): ?><div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= View::e($flashSuccess) ?></div><?php endif; ?>
<?php if (!empty($flashError)): ?><div class="alert alert-danger"><i class="fas fa-triangle-exclamation"></i> <?= View::e($flashError) ?></div><?php endif; ?>

        <section class="admin-pane <?= $tab === 'overview' ? 'active' : '' ?>" data-pane="overview">
            <div class="pane-header">
                <div><h2>Обзор KindRed</h2><p>Живая телеметрия прокси и аудит действий</p></div>
                <form method="post" action="/admin/cache/clear"><input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>"><button type="submit" class="btn-admin btn-ghost"><i class="fas fa-rotate"></i> Обновить пинг</button></form>
            </div>
            <div class="kpi-grid">
                <div class="kpi-card"><span class="kpi-label">Статус</span><strong class="kpi-val <?= !empty($st['online']) ? 'text-ok' : 'text-err' ?>"><?= !empty($st['online']) ? 'ОНЛАЙН' : 'ОФФЛАЙН' ?></strong><small><?= View::e(strtoupper((string)($st['source'] ?? 'tcp'))) ?><?= !empty($st['latency_ms']) ? ' · ' . (int)$st['latency_ms'] . ' мс' : '' ?></small></div>
                <div class="kpi-card"><span class="kpi-label">Игроки</span><strong class="kpi-val mono"><?= (int)($st['players']['online'] ?? 0) ?> / <?= (int)($st['players']['max'] ?? 0) ?></strong><small>Версия: <?= View::e($st['version'] ?? '1.21.X') ?></small></div>
                <div class="kpi-card"><span class="kpi-label">Промокод</span><strong class="kpi-val mono text-gold"><?= View::e($pr['code'] ?? '—') ?></strong><small><?= !empty($pr['enabled']) ? '-' . (int)($pr['discount'] ?? 0) . '%' : 'Выкл' ?></small></div>
                <div class="kpi-card"><span class="kpi-label">Контент</span><strong class="kpi-val"><?= count($ranks['anarchy'] ?? []) + count($ranks['vanilla'] ?? []) ?> рангов</strong><small><?= $faqCount ?> FAQ · <?= count($votes['sites'] ?? []) ?> топов</small></div>
            </div>
            <div class="panel-card">
                <h3><i class="fas fa-clock-rotate-left"></i> Журнал действий</h3>
<?php if (empty($audit)): ?><p class="muted">Записей пока нет.</p><?php else: ?>
                <div class="table-wrap"><table class="admin-table"><thead><tr><th>Время</th><th>Админ</th><th>Действие</th><th>IP</th></tr></thead><tbody>
<?php foreach ($audit as $row): ?><tr><td class="mono"><?= View::e($row['time'] ?? '') ?></td><td><strong><?= View::e($row['user'] ?? '') ?></strong></td><td><?= View::e($row['action'] ?? '') ?></td><td class="mono muted"><?= View::e($row['ip'] ?? '') ?></td></tr><?php endforeach; ?>
                </tbody></table></div>
<?php endif; ?>
            </div>
        </section>

        <section class="admin-pane <?= $tab === 'settings' ? 'active' : '' ?>" data-pane="settings">
            <form method="post" action="/admin/save/settings" class="admin-form">
                <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>">
                <div class="pane-header"><div><h2>Настройки, Анонс и Промокод</h2><p>Применяются на всём сайте мгновенно</p></div><button type="submit" class="btn-admin btn-primary"><i class="fas fa-floppy-disk"></i> Сохранить</button></div>
                <div class="panel-card">
                    <h3><i class="fas fa-server"></i> Сервер</h3>
                    <div class="form-grid-4">
                        <div class="field"><label>Название</label><input type="text" name="name" value="<?= View::e($settings['name'] ?? 'KindRed') ?>" required></div>
                        <div class="field"><label>IP</label><input type="text" name="ip" value="<?= View::e($settings['ip'] ?? '') ?>" required></div>
                        <div class="field"><label>Порт</label><input type="number" name="port" value="<?= (int)($settings['port'] ?? 25565) ?>" required></div>
                        <div class="field"><label>Версия</label><input type="text" name="version" value="<?= View::e($settings['version'] ?? '1.21.X') ?>"></div>
                    </div>
                </div>
                <div class="panel-card">
                    <h3><i class="fas fa-bullhorn"></i> Верхняя строка анонса</h3>
                    <label class="check-inline"><input type="checkbox" name="announcement_enabled" value="1" <?= !empty($ann['enabled']) ? 'checked' : '' ?>> <span>Показывать плашку вверху сайта</span></label>
                    <div class="form-grid-3" style="margin-top:12px;">
                        <div class="field"><label>Текст (RU)</label><input type="text" name="announcement_ru" value="<?= View::e($ann['text']['ru'] ?? '') ?>"></div>
                        <div class="field"><label>Текст (EN)</label><input type="text" name="announcement_en" value="<?= View::e($ann['text']['en'] ?? '') ?>"></div>
                        <div class="field"><label>Ссылка</label><input type="text" name="announcement_url" value="<?= View::e($ann['url'] ?? '/donate') ?>"></div>
                    </div>
                </div>
                <div class="panel-card">
                    <h3><i class="fas fa-ticket"></i> Промокод</h3>
                    <label class="check-inline"><input type="checkbox" name="promo_enabled" value="1" <?= !empty($pr['enabled']) ? 'checked' : '' ?>> <span>Включить купон промокода</span></label>
                    <div class="form-grid-3" style="margin-top:12px;">
                        <div class="field"><label>Код</label><input type="text" name="promo_code" value="<?= View::e($pr['code'] ?? '') ?>"></div>
                        <div class="field"><label>Скидка (%)</label><input type="number" name="promo_discount" min="0" max="99" value="<?= (int)($pr['discount'] ?? 45) ?>"></div>
                        <div class="field"><label>Команда в игре</label><input type="text" name="promo_ingame" value="<?= View::e($pr['ingame'] ?? '/code Nox1s') ?>"></div>
                    </div>
                    <div class="form-grid-2" style="margin-top:12px;">
                        <div class="field"><label>Бонус (RU)</label><input type="text" name="promo_bonus_ru" value="<?= View::e($pr['bonus']['ru'] ?? '') ?>"></div>
                        <div class="field"><label>Bonus (EN)</label><input type="text" name="promo_bonus_en" value="<?= View::e($pr['bonus']['en'] ?? '') ?>"></div>
                    </div>
                </div>
                <div class="panel-card">
                    <h3><i class="fas fa-share-nodes"></i> Соцсети и Магазин</h3>
                    <div class="form-grid-2">
                        <div class="field"><label>Discord</label><input type="url" name="contact_discord" value="<?= View::e($cnt['discord'] ?? '') ?>"></div>
                        <div class="field"><label>Telegram</label><input type="url" name="contact_telegram" value="<?= View::e($cnt['telegram'] ?? '') ?>"></div>
                        <div class="field"><label>VK</label><input type="url" name="contact_vk" value="<?= View::e($cnt['vk'] ?? '') ?>"></div>
                        <div class="field"><label>Магазин</label><input type="url" name="contact_shop" value="<?= View::e($cnt['shop'] ?? '') ?>"></div>
                        <div class="field"><label>Email</label><input type="email" name="contact_email" value="<?= View::e($cnt['email'] ?? '') ?>"></div>
                        <div class="field"><label class="check-inline" style="margin-top:26px;"><input type="checkbox" name="vanilla_donate_enabled" value="1" <?= !empty($settings['vanilla_donate_enabled']) ? 'checked' : '' ?>> <span>Открыть витрину Vanilla RPG</span></label></div>
                    </div>
                </div>
            </form>
        </section>

<?php foreach (['anarchy' => 'Anarchy', 'vanilla' => 'Vanilla RPG'] as $modeKey => $modeLabel): ?>
        <section class="admin-pane <?= $tab === 'ranks-' . $modeKey ? 'active' : '' ?>" data-pane="ranks-<?= $modeKey ?>">
            <form method="post" action="/admin/save/ranks" class="admin-form">
                <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>"><input type="hidden" name="mode" value="<?= $modeKey ?>">
                <div class="pane-header">
                    <div><h2>Привилегии <?= $modeLabel ?></h2><p>Настройка карточек витрины</p></div>
                    <div class="header-btns"><button type="button" class="btn-admin btn-ghost" data-add-rank="<?= $modeKey ?>"><i class="fas fa-plus"></i> Добавить</button><button type="submit" class="btn-admin btn-primary"><i class="fas fa-floppy-disk"></i> Сохранить</button></div>
                </div>
                <div class="repeater-list" id="rankList-<?= $modeKey ?>">
<?php foreach (($ranks[$modeKey] ?? []) as $i => $r): ?>
                    <div class="repeater-item">
                        <div class="repeater-bar">
                            <strong>#<?= $i + 1 ?> · <?= View::e($r['name'] ?? '') ?></strong>
                            <div class="repeater-controls">
                                <label class="check-inline"><input type="checkbox" name="ranks[<?= $i ?>][featured]" value="1" <?= !empty($r['featured']) ? 'checked' : '' ?>> <span>Хит</span></label>
                                <label class="check-inline"><input type="checkbox" name="ranks[<?= $i ?>][hidden]" value="1" <?= !empty($r['hidden']) ? 'checked' : '' ?>> <span>Скрыть</span></label>
                                <button type="button" class="btn-icon-del" data-remove-item><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                        <div class="form-grid-6">
                            <div class="field"><label>Slug</label><input type="text" name="ranks[<?= $i ?>][slug]" value="<?= View::e($r['slug'] ?? '') ?>"></div>
                            <div class="field"><label>Название</label><input type="text" name="ranks[<?= $i ?>][name]" value="<?= View::e($r['name'] ?? '') ?>" required></div>
                            <div class="field"><label>Иконка FA</label><input type="text" name="ranks[<?= $i ?>][icon]" value="<?= View::e($r['icon'] ?? 'fas fa-crown') ?>"></div>
                            <div class="field"><label>Цвет</label><input type="color" name="ranks[<?= $i ?>][color]" value="<?= View::e($r['color'] ?? '#dc2626') ?>"></div>
                            <div class="field"><label>Старая цена</label><input type="text" name="ranks[<?= $i ?>][old]" value="<?= View::e($r['old'] ?? '') ?>"></div>
                            <div class="field"><label>Цена</label><input type="text" name="ranks[<?= $i ?>][price]" value="<?= View::e($r['price'] ?? '') ?>" required></div>
                        </div>
                        <div class="field" style="margin-top:10px;"><label>Ссылка на товар (пусто = общий магазин)</label><input type="text" name="ranks[<?= $i ?>][shop_url]" value="<?= View::e($r['shop_url'] ?? '') ?>"></div>
                        <div class="form-grid-2" style="margin-top:10px;">
                            <div class="field"><label>Перки RU</label><textarea name="ranks[<?= $i ?>][perks_ru]" rows="4"><?= View::e(implode("\n", $r['perks']['ru'] ?? [])) ?></textarea></div>
                            <div class="field"><label>Perks EN</label><textarea name="ranks[<?= $i ?>][perks_en]" rows="4"><?= View::e(implode("\n", $r['perks']['en'] ?? [])) ?></textarea></div>
                        </div>
                    </div>
<?php endforeach; ?>
                </div>
            </form>
        </section>
<?php endforeach; ?>

        <section class="admin-pane <?= $tab === 'faq' ? 'active' : '' ?>" data-pane="faq">
            <form method="post" action="/admin/save/faq" class="admin-form">
                <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>">
                <div class="pane-header"><div><h2>База знаний FAQ</h2><p>Вопросы и ответы RU / EN</p></div><button type="submit" class="btn-admin btn-primary"><i class="fas fa-floppy-disk"></i> Сохранить</button></div>
<?php foreach ($faq as $catKey => $cat): ?>
                <div class="panel-card">
                    <div class="repeater-bar"><h3><i class="<?= View::e($cat['icon'] ?? 'fas fa-folder') ?>"></i> <?= View::e($cat['title']['ru'] ?? $catKey) ?></h3><button type="button" class="btn-admin btn-ghost btn-sm" data-add-faq="<?= View::e($catKey) ?>"><i class="fas fa-plus"></i> Вопрос</button></div>
                    <div class="repeater-list" id="faqList-<?= View::e($catKey) ?>">
<?php foreach (($cat['items'] ?? []) as $idx => $item): ?>
                        <div class="repeater-item compact">
                            <div class="repeater-bar"><span>#<?= $idx + 1 ?></span><button type="button" class="btn-icon-del" data-remove-item><i class="fas fa-trash"></i></button></div>
                            <div class="form-grid-2">
                                <div class="field"><label>Вопрос (RU)</label><input type="text" name="faq[<?= View::e($catKey) ?>][<?= $idx ?>][q_ru]" value="<?= View::e($item['q']['ru'] ?? '') ?>" required></div>
                                <div class="field"><label>Question (EN)</label><input type="text" name="faq[<?= View::e($catKey) ?>][<?= $idx ?>][q_en]" value="<?= View::e($item['q']['en'] ?? '') ?>"></div>
                                <div class="field"><label>Ответ (RU)</label><textarea name="faq[<?= View::e($catKey) ?>][<?= $idx ?>][a_ru]" rows="2" required><?= View::e($item['a']['ru'] ?? '') ?></textarea></div>
                                <div class="field"><label>Answer (EN)</label><textarea name="faq[<?= View::e($catKey) ?>][<?= $idx ?>][a_en]" rows="2"><?= View::e($item['a']['en'] ?? '') ?></textarea></div>
                            </div>
                        </div>
<?php endforeach; ?>
                    </div>
                </div>
<?php endforeach; ?>
            </form>
        </section>

        <section class="admin-pane <?= $tab === 'votes' ? 'active' : '' ?>" data-pane="votes">
            <form method="post" action="/admin/save/votes" class="admin-form">
                <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>">
                <div class="pane-header"><div><h2>Мониторинги (/vote)</h2><p>Награда и список рейтингов</p></div><div class="header-btns"><button type="button" class="btn-admin btn-ghost" data-add-vote><i class="fas fa-plus"></i> Добавить</button><button type="submit" class="btn-admin btn-primary"><i class="fas fa-floppy-disk"></i> Сохранить</button></div></div>
                <div class="panel-card"><div class="form-grid-2"><div class="field"><label>Награда (RU)</label><input type="text" name="reward_ru" value="<?= View::e($votes['reward']['ru'] ?? '') ?>"></div><div class="field"><label>Reward (EN)</label><input type="text" name="reward_en" value="<?= View::e($votes['reward']['en'] ?? '') ?>"></div></div></div>
                <div class="repeater-list" id="voteList">
<?php foreach (($votes['sites'] ?? []) as $idx => $vs): ?>
                    <div class="repeater-item compact">
                        <div class="repeater-bar"><strong><?= View::e($vs['title'] ?? '') ?></strong><button type="button" class="btn-icon-del" data-remove-item><i class="fas fa-trash"></i></button></div>
                        <div class="form-grid-3">
                            <div class="field"><label>Название</label><input type="text" name="sites[<?= $idx ?>][title]" value="<?= View::e($vs['title'] ?? '') ?>" required></div>
                            <div class="field"><label>Иконка FA</label><input type="text" name="sites[<?= $idx ?>][icon]" value="<?= View::e($vs['icon'] ?? 'fas fa-trophy') ?>"></div>
                            <div class="field"><label>URL</label><input type="url" name="sites[<?= $idx ?>][url]" value="<?= View::e($vs['url'] ?? '') ?>" required></div>
                        </div>
                        <div class="form-grid-2" style="margin-top:10px;">
                            <div class="field"><label>Описание (RU)</label><input type="text" name="sites[<?= $idx ?>][desc_ru]" value="<?= View::e($vs['desc']['ru'] ?? '') ?>"></div>
                            <div class="field"><label>Description (EN)</label><input type="text" name="sites[<?= $idx ?>][desc_en]" value="<?= View::e($vs['desc']['en'] ?? '') ?>"></div>
                        </div>
                    </div>
<?php endforeach; ?>
                </div>
            </form>
        </section>

        <section class="admin-pane <?= $tab === 'security' ? 'active' : '' ?>" data-pane="security">
            <div class="pane-header"><div><h2>Безопасность и Бэкап</h2><p>Смена доступа и экспорт JSON</p></div></div>
            <div class="form-grid-2">
                <div class="panel-card">
                    <h3><i class="fas fa-key"></i> Смена пароля</h3>
                    <form method="post" action="/admin/password" class="admin-form">
                        <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>">
                        <div class="field"><label>Логин</label><input type="text" name="username" value="<?= View::e($adminUser) ?>" minlength="3" required></div>
                        <div class="field"><label>Текущий пароль</label><input type="password" name="current_password" required></div>
                        <div class="field"><label>Новый пароль (8+)</label><input type="password" name="new_password" minlength="8" required></div>
                        <div class="field"><label>Подтверждение</label><input type="password" name="confirm_password" minlength="8" required></div>
                        <button type="submit" class="btn-admin btn-primary">Обновить пароль</button>
                    </form>
                </div>
                <div class="panel-card">
                    <h3><i class="fas fa-database"></i> Резервное копирование</h3>
                    <a href="/admin/export" class="btn-admin btn-ghost full" style="margin-bottom:18px;"><i class="fas fa-download"></i> Скачать JSON-бэкап</a>
                    <hr class="divider">
                    <form method="post" action="/admin/reset" onsubmit="return confirm('Сбросить контент к заводским настройкам?');">
                        <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>">
                        <button type="submit" class="btn-admin btn-danger-ghost full"><i class="fas fa-rotate-left"></i> Сбросить контент по умолчанию</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>
