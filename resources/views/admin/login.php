<?php use App\Core\View; ?>
<div class="auth-screen">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="auth-emblem"><i class="fas fa-crown"></i></span>
            <div>
                <h1>KIND<span>RED</span> Admin</h1>
                <p><?= $isConfigured ? 'Авторизация администратора' : 'Первичная настройка безопасности' ?></p>
            </div>
        </div>
<?php if (!empty($error)): ?><div class="alert alert-danger"><i class="fas fa-circle-exclamation"></i> <?= View::e($error) ?></div><?php endif; ?>
<?php if (!$isConfigured): ?>
        <div class="alert alert-info"><i class="fas fa-shield-halved"></i> Задайте логин и надёжный мастер-пароль (мин. 8 символов) — хэш сохранится в закрытом хранилище.</div>
        <form method="post" action="/admin/setup" class="admin-form">
            <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>">
            <div class="field"><label>Логин</label><input type="text" name="username" value="Nox1s" minlength="3" required></div>
            <div class="field"><label>Мастер-пароль</label><input type="password" name="password" minlength="8" required></div>
            <div class="field"><label>Повторите пароль</label><input type="password" name="password_confirm" minlength="8" required></div>
            <button type="submit" class="btn-admin btn-primary full"><i class="fas fa-key"></i> Создать и войти</button>
        </form>
<?php else: ?>
        <form method="post" action="/admin/login" class="admin-form">
            <input type="hidden" name="_csrf" value="<?= View::e($csrf) ?>">
            <div class="field"><label>Логин</label><input type="text" name="username" required <?= $lockout > 0 ? 'disabled' : '' ?>></div>
            <div class="field"><label>Пароль</label><input type="password" name="password" required <?= $lockout > 0 ? 'disabled' : '' ?>></div>
            <button type="submit" class="btn-admin btn-primary full" <?= $lockout > 0 ? 'disabled' : '' ?>><i class="fas fa-right-to-bracket"></i> Войти</button>
        </form>
<?php endif; ?>
        <div class="auth-foot"><a href="/"><i class="fas fa-arrow-left"></i> На сайт</a></div>
    </div>
</div>
