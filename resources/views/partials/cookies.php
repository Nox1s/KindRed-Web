<?php use App\Core\View; ?>
    <div class="cookie-bar" id="cookieBanner" role="region" aria-label="Cookies">
        <div class="cookie-bar-text">
            <i class="fas fa-cookie-bite text-gold"></i>
            <span><?= View::e($t->str('cookie.text')) ?> <a href="/privacy"><?= View::e($t->str('footer.privacy')) ?></a>.</span>
        </div>
        <div class="cookie-bar-btns">
            <button type="button" class="btn btn-sm btn-ghost" data-cookie-action="open"><?= View::e($t->str('cookie.customize')) ?></button>
            <button type="button" class="btn btn-sm btn-primary" data-cookie-action="accept"><?= View::e($t->str('cookie.accept')) ?></button>
        </div>
    </div>

    <div class="modal-backdrop" id="cookieModal" role="dialog" aria-modal="true" aria-labelledby="cookieModalTitle">
        <div class="modal-card">
            <h3 id="cookieModalTitle"><?= View::e($t->str('cookie.title')) ?></h3>
            <p class="modal-sub"><?= View::e($t->str('cookie.sub')) ?></p>
            <label class="switch-row"><span><?= View::e($t->str('cookie.nec')) ?></span><input type="checkbox" checked disabled></label>
            <label class="switch-row"><span><?= View::e($t->str('cookie.analytics')) ?></span><input type="checkbox" id="cookieAnalytics" checked></label>
            <div class="modal-actions">
                <button type="button" class="btn btn-sm btn-ghost" data-cookie-action="close"><?= View::e($t->str('cookie.close')) ?></button>
                <button type="button" class="btn btn-sm btn-primary" data-cookie-action="save"><?= View::e($t->str('cookie.save')) ?></button>
            </div>
        </div>
    </div>
