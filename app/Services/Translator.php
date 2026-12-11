<?php
declare(strict_types=1);

namespace App\Services;

final class Translator
{
    private const COOKIE_NAME = 'kindred_lang';

    private string $locale;
    private array $messages;
    private array $fallback;

    public function __construct(
        private string $langDir,
        private array $supported = ['ru', 'en'],
        string $default = 'ru'
    ) {
        $this->langDir = rtrim($this->langDir, '/');
        $this->locale = $this->detect($default);
        $this->fallback = $this->load($default);
        $this->messages = $this->locale === $default ? $this->fallback : $this->load($this->locale);
    }

    public function locale(): string { return $this->locale; }
    public function isSupported(string $locale): bool { return in_array($locale, $this->supported, true); }

    public function persistLocale(string $locale): void
    {
        if (!$this->isSupported($locale)) return;
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? null) === '443');
        setcookie(self::COOKIE_NAME, $locale, ['expires' => time() + 31536000, 'path' => '/', 'secure' => $isHttps, 'httponly' => false, 'samesite' => 'Lax']);
        $this->locale = $locale;
    }

    public function str(string $key, array $replace = []): string
    {
        $val = $this->lookup($this->messages, $key) ?? $this->lookup($this->fallback, $key) ?? $key;
        if (!is_string($val)) return $key;
        foreach ($replace as $k => $v) {
            $val = str_replace(':' . $k, (string)$v, $val);
        }
        return $val;
    }

    public function pick(mixed $field, string $default = ''): string
    {
        if (is_string($field)) return $field;
        if (is_array($field)) return (string)($field[$this->locale] ?? $field['ru'] ?? reset($field) ?: $default);
        return $default;
    }

    public function pickList(mixed $field): array
    {
        if (!is_array($field)) return [];
        if (isset($field[$this->locale]) && is_array($field[$this->locale])) return $field[$this->locale];
        if (isset($field['ru']) && is_array($field['ru'])) return $field['ru'];
        return array_is_list($field) ? $field : [];
    }

    private function detect(string $default): string
    {
        $cookie = $_COOKIE[self::COOKIE_NAME] ?? null;
        if (is_string($cookie) && $this->isSupported($cookie)) return $cookie;
        $header = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
        if (is_string($header) && $header !== '') {
            $primary = strtolower(substr(trim($header), 0, 2));
            if ($this->isSupported($primary)) return $primary;
        }
        return $default;
    }

    private function load(string $locale): array
    {
        $file = $this->langDir . '/' . $locale . '.php';
        $data = is_file($file) ? require $file : [];
        return is_array($data) ? $data : [];
    }

    private function lookup(array $tree, string $key): mixed
    {
        $cur = $tree;
        foreach (explode('.', $key) as $seg) {
            if (!is_array($cur) || !array_key_exists($seg, $cur)) return null;
            $cur = $cur[$seg];
        }
        return $cur;
    }
}
