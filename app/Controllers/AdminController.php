<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\DataStore;
use App\Services\MinecraftPinger;
use App\Services\Translator;

final class AdminController
{
    public function __construct(
        private DataStore $store,
        private Auth $auth,
        private Translator $t,
        private View $view
    ) {}

    public function loginForm(Request $req): void
    {
        if ($this->auth->check()) Response::redirect('/admin');
        Response::html($this->view->render('admin/login', [
            'pageTitle'    => 'KindRed Admin',
            'isConfigured' => $this->auth->isConfigured(),
            'lockout'      => $this->auth->remainingLockout($req->ip()),
            'csrf'         => $this->auth->csrfToken(),
            'error'        => $this->auth->flash('error'),
        ], 'admin'));
    }

    public function setupSubmit(Request $req): void
    {
        if ($this->auth->isConfigured()) Response::redirect('/admin/login');
        if (!$this->auth->verifyCsrf($req->str('_csrf'))) {
            $this->auth->flash('error', 'Ошибка CSRF. Попробуйте снова.');
            Response::redirect('/admin/login');
        }
        $user = $req->str('username');
        $pass = $req->str('password');
        if (strlen($user) < 3 || strlen($pass) < 8 || $pass !== $req->str('password_confirm')) {
            $this->auth->flash('error', 'Логин от 3 символов, пароль от 8 символов и должен совпадать.');
            Response::redirect('/admin/login');
        }
        $this->auth->setupInitialAdmin($user, $pass);
        $this->store->appendAudit($user, 'Создан мастер-аккаунт администратора', $req->ip());
        $this->auth->flash('success', 'Панель администратора настроена.');
        Response::redirect('/admin');
    }

    public function loginSubmit(Request $req): void
    {
        if (!$this->auth->verifyCsrf($req->str('_csrf'))) {
            $this->auth->flash('error', 'Сессия устарела. Обновите страницу.');
            Response::redirect('/admin/login');
        }
        if ($this->auth->isLockedOut($req->ip())) {
            $m = (int)ceil($this->auth->remainingLockout($req->ip()) / 60);
            $this->auth->flash('error', "Слишком много попыток. Подождите {$m} мин.");
            Response::redirect('/admin/login');
        }
        if ($this->auth->attempt($req->str('username'), $req->str('password'), $req->ip())) {
            $this->store->appendAudit($this->auth->username(), 'Вход в панель управления', $req->ip());
            Response::redirect('/admin');
        }
        $this->auth->flash('error', 'Неверный логин или пароль.');
        Response::redirect('/admin/login');
    }

    public function logout(Request $req): void
    {
        if ($this->auth->verifyCsrf($req->str('_csrf'))) $this->auth->logout();
        Response::redirect('/admin/login');
    }

    public function dashboard(Request $req): void
    {
        $this->requireAuth();
        $settings = $this->store->get('settings');
        $pinger = new MinecraftPinger(
            (string)($settings['ip'] ?? 'kindred.imba.land'),
            (int)($settings['port'] ?? 25565),
            (string)($settings['version'] ?? '1.21.X'),
            (int)($settings['status_cache_ttl'] ?? 45),
            BASE_PATH . '/storage/cache'
        );

        Response::html($this->view->render('admin/dashboard', [
            'pageTitle'    => 'KindRed Admin',
            'adminUser'    => $this->auth->username(),
            'csrf'         => $this->auth->csrfToken(),
            'flashSuccess' => $this->auth->flash('success'),
            'flashError'   => $this->auth->flash('error'),
            'activeTab'    => $req->query('tab', 'overview'),
            'serverStatus' => $pinger->status(),
            'settings'     => $settings,
            'ranks'        => $this->store->get('ranks'),
            'faq'          => $this->store->get('faq'),
            'votes'        => $this->store->get('votes'),
            'audit'        => $this->store->get('audit'),
        ], 'admin'));
    }

    public function saveSettings(Request $req): void
    {
        $this->requireAuthAndCsrf($req);
        $updated = array_replace_recursive($this->store->get('settings'), [
            'name'    => $req->str('name', 'KindRed'),
            'domain'  => $req->str('domain', 'kindredd.ru'),
            'ip'      => $req->str('ip', 'kindred.imba.land'),
            'port'    => max(1, min(65535, (int)$req->input('port', 25565))),
            'version' => $req->str('version', '1.21.X'),
            'vanilla_donate_enabled' => $req->bool('vanilla_donate_enabled'),
            'announcement' => [
                'enabled' => $req->bool('announcement_enabled'),
                'text'    => ['ru' => $req->str('announcement_ru'), 'en' => $req->str('announcement_en')],
                'url'     => $req->str('announcement_url'),
            ],
            'promo' => [
                'enabled'  => $req->bool('promo_enabled'),
                'code'     => $req->str('promo_code', 'Nox1S2602'),
                'discount' => max(0, min(99, (int)$req->input('promo_discount', 45))),
                'ingame'   => $req->str('promo_ingame', '/code Nox1s'),
                'bonus'    => ['ru' => $req->str('promo_bonus_ru'), 'en' => $req->str('promo_bonus_en')],
            ],
            'contacts' => [
                'discord'  => $req->str('contact_discord'),
                'vk'       => $req->str('contact_vk'),
                'telegram' => $req->str('contact_telegram'),
                'shop'     => $req->str('contact_shop'),
                'email'    => $req->str('contact_email'),
            ],
        ]);
        $this->store->save('settings', $updated);
        $this->store->appendAudit($this->auth->username(), 'Обновлены настройки и промокод', $req->ip());
        $this->auth->flash('success', 'Настройки сохранены.');
        Response::redirect('/admin?tab=settings');
    }

    public function saveRanks(Request $req): void
    {
        $this->requireAuthAndCsrf($req);
        $mode = in_array($req->str('mode'), ['anarchy', 'vanilla'], true) ? $req->str('mode') : 'anarchy';
        $clean = [];
        foreach ((array)$req->input('ranks', []) as $item) {
            if (!is_array($item) || trim((string)($item['name'] ?? '')) === '') continue;
            $perksRu = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string)($item['perks_ru'] ?? '')) ?: [])));
            $perksEn = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string)($item['perks_en'] ?? '')) ?: [])));
            $color = trim((string)($item['color'] ?? '#dc2626'));
            if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $color)) $color = '#dc2626';

            $clean[] = [
                'slug'     => preg_replace('/[^a-z0-9_-]/', '', strtolower((string)($item['slug'] ?? 'rank'))) ?: 'rank',
                'name'     => trim((string)$item['name']),
                'icon'     => trim((string)($item['icon'] ?? 'fas fa-crown')),
                'color'    => $color,
                'old'      => trim((string)($item['old'] ?? '')),
                'price'    => trim((string)($item['price'] ?? '0₽')),
                'featured' => !empty($item['featured']),
                'hidden'   => !empty($item['hidden']),
                'shop_url' => trim((string)($item['shop_url'] ?? '')),
                'perks'    => ['ru' => $perksRu, 'en' => $perksEn ?: $perksRu],
            ];
        }
        $all = $this->store->get('ranks');
        $all[$mode] = $clean;
        $this->store->save('ranks', $all);
        $this->store->appendAudit($this->auth->username(), "Обновлены привилегии {$mode}", $req->ip());
        $this->auth->flash('success', 'Витрина привилегий сохранена.');
        Response::redirect('/admin?tab=ranks-' . $mode);
    }

    public function saveFaq(Request $req): void
    {
        $this->requireAuthAndCsrf($req);
        $current = $this->store->get('faq');
        $posted = (array)$req->input('faq', []);
        foreach ($current as $catKey => &$catData) {
            $items = [];
            foreach ((array)($posted[$catKey] ?? []) as $row) {
                $qRu = trim((string)($row['q_ru'] ?? ''));
                $aRu = trim((string)($row['a_ru'] ?? ''));
                if ($qRu === '' || $aRu === '') continue;
                $items[] = [
                    'q' => ['ru' => $qRu, 'en' => trim((string)($row['q_en'] ?? '')) ?: $qRu],
                    'a' => ['ru' => $aRu, 'en' => trim((string)($row['a_en'] ?? '')) ?: $aRu],
                ];
            }
            $catData['items'] = $items;
        }
        unset($catData);
        $this->store->save('faq', $current);
        $this->store->appendAudit($this->auth->username(), 'Обновлён раздел FAQ', $req->ip());
        $this->auth->flash('success', 'FAQ успешно сохранён.');
        Response::redirect('/admin?tab=faq');
    }

    public function saveVotes(Request $req): void
    {
        $this->requireAuthAndCsrf($req);
        $sites = [];
        foreach ((array)$req->input('sites', []) as $row) {
            $title = trim((string)($row['title'] ?? ''));
            $url = trim((string)($row['url'] ?? ''));
            if ($title === '' || $url === '') continue;
            $sites[] = [
                'title' => $title,
                'icon'  => trim((string)($row['icon'] ?? 'fas fa-trophy')),
                'url'   => $url,
                'desc'  => ['ru' => trim((string)($row['desc_ru'] ?? '')), 'en' => trim((string)($row['desc_en'] ?? ''))],
            ];
        }
        $this->store->save('votes', [
            'reward' => ['ru' => $req->str('reward_ru'), 'en' => $req->str('reward_en')],
            'sites'  => $sites,
        ]);
        $this->store->appendAudit($this->auth->username(), 'Обновлены мониторинги голосования', $req->ip());
        $this->auth->flash('success', 'Мониторинги обновлены.');
        Response::redirect('/admin?tab=votes');
    }

    public function changePassword(Request $req): void
    {
        $this->requireAuthAndCsrf($req);
        $user = $req->str('username', $this->auth->username());
        $newP = $req->str('new_password');
        if ($newP !== $req->str('confirm_password') || strlen($newP) < 8) {
            $this->auth->flash('error', 'Новый пароль от 8 символов и должен совпадать.');
            Response::redirect('/admin?tab=security');
        }
        if (!$this->auth->updateCredentials($user, $req->str('current_password'), $newP)) {
            $this->auth->flash('error', 'Неверный текущий пароль.');
            Response::redirect('/admin?tab=security');
        }
        $this->store->appendAudit($user, 'Смена пароля администратора', $req->ip());
        $this->auth->flash('success', 'Учётные данные обновлены.');
        Response::redirect('/admin?tab=security');
    }

    public function clearCache(Request $req): void
    {
        $this->requireAuthAndCsrf($req);
        $s = $this->store->get('settings');
        (new MinecraftPinger((string)($s['ip'] ?? 'kindred.imba.land'), (int)($s['port'] ?? 25565), '1.21.X', 45, BASE_PATH . '/storage/cache'))->clearCache();
        $this->store->appendAudit($this->auth->username(), 'Сброс кэша пинга сервера', $req->ip());
        $this->auth->flash('success', 'Кэш статуса обновлён.');
        Response::redirect('/admin?tab=overview');
    }

    public function exportBackup(): void
    {
        $this->requireAuth();
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="kindred-backup-' . date('Ymd-His') . '.json"');
        echo json_encode($this->store->exportAll(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public function resetDefaults(Request $req): void
    {
        $this->requireAuthAndCsrf($req);
        $this->store->resetToDefaults();
        $this->store->appendAudit($this->auth->username(), 'Сброс контента к заводским настройкам', $req->ip());
        $this->auth->flash('success', 'Контент сброшен по умолчанию.');
        Response::redirect('/admin?tab=security');
    }

    private function requireAuth(): void { if (!$this->auth->check()) Response::redirect('/admin/login'); }
    private function requireAuthAndCsrf(Request $req): void
    {
        $this->requireAuth();
        if (!$this->auth->verifyCsrf($req->str('_csrf'))) {
            $this->auth->flash('error', 'Недействительный CSRF-токен.');
            Response::redirect('/admin');
        }
    }
}
