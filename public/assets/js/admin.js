/**
 * KindRed Blood Abyss — Admin Interactive Module
 */
(() => {
    'use strict';
    let uid = Date.now();

    document.querySelectorAll('[data-admin-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.adminTab;
            document.querySelectorAll('[data-admin-tab]').forEach((b) => b.classList.toggle('active', b === btn));
            document.querySelectorAll('[data-pane]').forEach((p) => p.classList.toggle('active', p.dataset.pane === target));
            const url = new URL(window.location.href);
            url.searchParams.set('tab', target);
            history.replaceState(null, '', url.toString());
        });
    });

    document.addEventListener('click', (e) => {
        const del = e.target.closest('[data-remove-item]');
        if (!del) return;
        const item = del.closest('.repeater-item');
        if (item && confirm('Удалить этот элемент? Нажмите «Сохранить» для применения.')) item.remove();
    });

    document.querySelectorAll('[data-add-rank]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.dataset.addRank;
            const list = document.getElementById(`rankList-${mode}`);
            if (!list) return;
            const i = ++uid;
            const div = document.createElement('div');
            div.className = 'repeater-item';
            div.innerHTML = `
                <div class="repeater-bar">
                    <strong>Новая привилегия</strong>
                    <div class="repeater-controls">
                        <label class="check-inline"><input type="checkbox" name="ranks[${i}][featured]" value="1"> <span>Хит</span></label>
                        <label class="check-inline"><input type="checkbox" name="ranks[${i}][hidden]" value="1"> <span>Скрыть</span></label>
                        <button type="button" class="btn-icon-del" data-remove-item><i class="fas fa-trash"></i></button>
                    </div>
                </div>
                <div class="form-grid-6">
                    <div class="field"><label>Slug</label><input type="text" name="ranks[${i}][slug]" value="new-rank"></div>
                    <div class="field"><label>Название</label><input type="text" name="ranks[${i}][name]" placeholder="★ Legend ★" required></div>
                    <div class="field"><label>Иконка FA</label><input type="text" name="ranks[${i}][icon]" value="fas fa-crown"></div>
                    <div class="field"><label>Цвет</label><input type="color" name="ranks[${i}][color]" value="#dc2626"></div>
                    <div class="field"><label>Старая цена</label><input type="text" name="ranks[${i}][old]" placeholder="200₽"></div>
                    <div class="field"><label>Цена</label><input type="text" name="ranks[${i}][price]" placeholder="110₽" required></div>
                </div>
                <div class="field" style="margin-top:10px;"><label>Ссылка на товар</label><input type="text" name="ranks[${i}][shop_url]"></div>
                <div class="form-grid-2" style="margin-top:10px;">
                    <div class="field"><label>Перки RU</label><textarea name="ranks[${i}][perks_ru]" rows="4"></textarea></div>
                    <div class="field"><label>Perks EN</label><textarea name="ranks[${i}][perks_en]" rows="4"></textarea></div>
                </div>`;
            list.prepend(div);
        });
    });

    document.querySelectorAll('[data-add-faq]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.addFaq;
            const list = document.getElementById(`faqList-${cat}`);
            if (!list) return;
            const i = ++uid;
            const div = document.createElement('div');
            div.className = 'repeater-item compact';
            div.innerHTML = `
                <div class="repeater-bar"><span>Новый вопрос</span><button type="button" class="btn-icon-del" data-remove-item><i class="fas fa-trash"></i></button></div>
                <div class="form-grid-2">
                    <div class="field"><label>Вопрос (RU)</label><input type="text" name="faq[${cat}][${i}][q_ru]" required></div>
                    <div class="field"><label>Question (EN)</label><input type="text" name="faq[${cat}][${i}][q_en]"></div>
                    <div class="field"><label>Ответ (RU)</label><textarea name="faq[${cat}][${i}][a_ru]" rows="2" required></textarea></div>
                    <div class="field"><label>Answer (EN)</label><textarea name="faq[${cat}][${i}][a_en]" rows="2"></textarea></div>
                </div>`;
            list.appendChild(div);
        });
    });

    document.querySelectorAll('[data-add-vote]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const list = document.getElementById('voteList');
            if (!list) return;
            const i = ++uid;
            const div = document.createElement('div');
            div.className = 'repeater-item compact';
            div.innerHTML = `
                <div class="repeater-bar"><strong>Новый мониторинг</strong><button type="button" class="btn-icon-del" data-remove-item><i class="fas fa-trash"></i></button></div>
                <div class="form-grid-3">
                    <div class="field"><label>Название</label><input type="text" name="sites[${i}][title]" required></div>
                    <div class="field"><label>Иконка FA</label><input type="text" name="sites[${i}][icon]" value="fas fa-trophy"></div>
                    <div class="field"><label>URL</label><input type="url" name="sites[${i}][url]" required></div>
                </div>
                <div class="form-grid-2" style="margin-top:10px;">
                    <div class="field"><label>Описание (RU)</label><input type="text" name="sites[${i}][desc_ru]"></div>
                    <div class="field"><label>Description (EN)</label><input type="text" name="sites[${i}][desc_en]"></div>
                </div>`;
            list.appendChild(div);
        });
    });
})();
