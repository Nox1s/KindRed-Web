<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

if (PHP_SAPI === 'cli-server') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($uriPath !== '/' && is_file(__DIR__ . $uriPath)) {
        return false;
    }
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

use App\Controllers\AdminController;
use App\Controllers\ApiController;
use App\Controllers\PageController;
use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\View;
use App\Services\DataStore;
use App\Services\Translator;

$request    = Request::capture();
$store      = new DataStore(BASE_PATH . '/storage/data', BASE_PATH . '/config/defaults.php');
$settings   = $store->get('settings');
$translator = new Translator(
    BASE_PATH . '/resources/lang',
    $settings['locales'] ?? ['ru', 'en'],
    $settings['default_locale'] ?? 'ru'
);
$auth = new Auth(BASE_PATH . '/storage/data', BASE_PATH . '/storage/cache');
$view = new View(BASE_PATH . '/resources/views', [
    'settings' => $settings,
    't'        => $translator,
    'req'      => $request,
]);

// Language switcher (?lang=ru|en)
$langParam = $request->query('lang');
if (is_string($langParam) && $translator->isSupported(strtolower($langParam))) {
    $translator->persistLocale(strtolower($langParam));
    Response::redirect($request->path());
}

$router = new Router();
$pages  = new PageController($store, $translator, $view);
$api    = new ApiController($store);
$admin  = new AdminController($store, $auth, $translator, $view);

// Legacy .html -> Clean URL 301 redirects
$legacyMap = [
    '/index.html'         => '/',
    '/rules.html'         => '/rules',
    '/rules-anarchy.html' => '/rules/anarchy',
    '/rules-vanilla.html' => '/rules/vanilla',
    '/donate.html'        => '/donate',
    '/vote.html'          => '/vote',
    '/links.html'         => '/links',
    '/help.html'          => '/help',
    '/privacy.html'       => '/privacy',
    '/terms.html'         => '/terms',
];
if (isset($legacyMap[$request->path()])) {
    Response::redirect($legacyMap[$request->path()], 301);
}

// Public routes
$router->get('/', [$pages, 'home']);
$router->get('/rules', [$pages, 'rules']);
$router->get('/rules/anarchy', [$pages, 'rulesAnarchy']);
$router->get('/rules/vanilla', [$pages, 'rulesVanilla']);
$router->get('/donate', [$pages, 'donate']);
$router->get('/vote', [$pages, 'vote']);
$router->get('/links', [$pages, 'links']);
$router->get('/help', [$pages, 'help']);
$router->get('/privacy', [$pages, 'privacy']);
$router->get('/terms', [$pages, 'terms']);

// JSON API
$router->get('/api/status', [$api, 'status']);

// Admin Panel
$router->get('/admin/login', [$admin, 'loginForm']);
$router->post('/admin/login', [$admin, 'loginSubmit']);
$router->post('/admin/setup', [$admin, 'setupSubmit']);
$router->post('/admin/logout', [$admin, 'logout']);
$router->get('/admin', [$admin, 'dashboard']);
$router->post('/admin/save/settings', [$admin, 'saveSettings']);
$router->post('/admin/save/ranks', [$admin, 'saveRanks']);
$router->post('/admin/save/faq', [$admin, 'saveFaq']);
$router->post('/admin/save/votes', [$admin, 'saveVotes']);
$router->post('/admin/password', [$admin, 'changePassword']);
$router->post('/admin/cache/clear', [$admin, 'clearCache']);
$router->get('/admin/export', [$admin, 'exportBackup']);
$router->post('/admin/reset', [$admin, 'resetDefaults']);

$router->dispatch($request, [$pages, 'notFound']);
