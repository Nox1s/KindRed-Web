<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 900;

    private string $adminFile;
    private string $attemptsFile;

    public function __construct(string $dataDir, string $cacheDir)
    {
        $this->adminFile = rtrim($dataDir, '/') . '/admin.json';
        $this->attemptsFile = rtrim($cacheDir, '/') . '/login_attempts.json';
        $this->ensureSession();
    }

    public function isConfigured(): bool
    {
        $envHash = getenv('KINDRED_ADMIN_HASH');
        return (is_string($envHash) && $envHash !== '') || is_file($this->adminFile);
    }

    public function setupInitialAdmin(string $username, string $password): bool
    {
        if ($this->isConfigured() || strlen(trim($username)) < 3 || strlen($password) < 8) {
            return false;
        }
        $payload = [
            'username'      => trim($username),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at'    => date('c'),
            'updated_at'    => date('c'),
        ];
        $this->writeJson($this->adminFile, $payload);
        $this->loginSession($payload['username']);
        return true;
    }

    public function attempt(string $username, string $password, string $ip): bool
    {
        if ($this->isLockedOut($ip)) {
            return false;
        }
        $creds = $this->getCredentials();
        if ($creds === null) {
            return false;
        }
        if (hash_equals($creds['username'], trim($username)) && password_verify($password, $creds['password_hash'])) {
            $this->clearAttempts($ip);
            $this->loginSession($creds['username']);
            return true;
        }
        $this->recordFailedAttempt($ip);
        return false;
    }

    public function updateCredentials(string $newUsername, string $currentPassword, string $newPassword): bool
    {
        $creds = $this->getCredentials();
        if ($creds === null || !password_verify($currentPassword, $creds['password_hash'])) {
            return false;
        }
        if (strlen(trim($newUsername)) < 3 || strlen($newPassword) < 8) {
            return false;
        }
        $payload = [
            'username'      => trim($newUsername),
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'created_at'    => $creds['created_at'] ?? date('c'),
            'updated_at'    => date('c'),
        ];
        $this->writeJson($this->adminFile, $payload);
        $_SESSION['kindred_admin_user'] = $payload['username'];
        return true;
    }

    public function check(): bool { return !empty($_SESSION['kindred_admin_auth']); }
    public function username(): string { return (string)($_SESSION['kindred_admin_user'] ?? 'admin'); }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public function csrfToken(): string
    {
        if (empty($_SESSION['kindred_csrf'])) {
            $_SESSION['kindred_csrf'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['kindred_csrf'];
    }

    public function verifyCsrf(?string $token): bool
    {
        $expected = $_SESSION['kindred_csrf'] ?? '';
        return is_string($token) && $expected !== '' && hash_equals($expected, $token);
    }

    public function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['kindred_flash'][$key] = $message;
            return null;
        }
        $val = $_SESSION['kindred_flash'][$key] ?? null;
        unset($_SESSION['kindred_flash'][$key]);
        return is_string($val) ? $val : null;
    }

    public function isLockedOut(string $ip): bool { return $this->remainingLockout($ip) > 0; }

    public function remainingLockout(string $ip): int
    {
        $all = $this->readJson($this->attemptsFile);
        $entry = $all[$ip] ?? null;
        if (!is_array($entry) || ($entry['count'] ?? 0) < self::MAX_ATTEMPTS) {
            return 0;
        }
        return max(0, self::LOCKOUT_SECONDS - (time() - (int)($entry['last'] ?? 0)));
    }

    private function recordFailedAttempt(string $ip): void
    {
        $all = $this->readJson($this->attemptsFile);
        $entry = $all[$ip] ?? ['count' => 0, 'last' => 0];
        if ((time() - (int)$entry['last']) > self::LOCKOUT_SECONDS) {
            $entry['count'] = 0;
        }
        $entry['count'] = (int)$entry['count'] + 1;
        $entry['last'] = time();
        $all[$ip] = $entry;
        $this->writeJson($this->attemptsFile, $all);
    }

    private function clearAttempts(string $ip): void
    {
        $all = $this->readJson($this->attemptsFile);
        if (isset($all[$ip])) {
            unset($all[$ip]);
            $this->writeJson($this->attemptsFile, $all);
        }
    }

    private function getCredentials(): ?array
    {
        $envHash = getenv('KINDRED_ADMIN_HASH');
        if (is_string($envHash) && $envHash !== '') {
            return ['username' => getenv('KINDRED_ADMIN_USER') ?: 'admin', 'password_hash' => $envHash];
        }
        if (!is_file($this->adminFile)) {
            return null;
        }
        $data = $this->readJson($this->adminFile);
        return (!empty($data['username']) && !empty($data['password_hash'])) ? $data : null;
    }

    private function loginSession(string $username): void
    {
        session_regenerate_id(true);
        $_SESSION['kindred_admin_auth'] = true;
        $_SESSION['kindred_admin_user'] = $username;
        $_SESSION['kindred_csrf'] = bin2hex(random_bytes(32));
    }

    private function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? null) === '443');
        session_name('kindred_sid');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $isHttps, 'httponly' => true, 'samesite' => 'Lax']);
        @session_start();
    }

    private function readJson(string $file): array
    {
        if (!is_file($file)) return [];
        $d = json_decode((string)@file_get_contents($file), true);
        return is_array($d) ? $d : [];
    }

    private function writeJson(string $file, array $data): void
    {
        $dir = dirname($file);
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
        @file_put_contents($tmp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        @rename($tmp, $file);
    }
}
