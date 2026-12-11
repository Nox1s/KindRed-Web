<?php
declare(strict_types=1);

namespace App\Services;

final class DataStore
{
    private string $dataDir;
    private array $defaults;
    private array $cache = [];

    public function __construct(string $dataDir, string $defaultsFile)
    {
        $this->dataDir = rtrim($dataDir, '/');
        if (!is_dir($this->dataDir)) {
            @mkdir($this->dataDir, 0775, true);
        }
        $loaded = is_file($defaultsFile) ? require $defaultsFile : [];
        $this->defaults = is_array($loaded) ? $loaded : [];
    }

    public function get(string $collection): array
    {
        if (isset($this->cache[$collection])) {
            return $this->cache[$collection];
        }
        $file = $this->path($collection);
        $default = $this->defaults[$collection] ?? [];
        if (!is_file($file)) {
            return $this->cache[$collection] = $default;
        }
        $decoded = json_decode((string)@file_get_contents($file), true);
        if (!is_array($decoded)) {
            return $this->cache[$collection] = $default;
        }
        if ($collection === 'settings') {
            $decoded = array_replace_recursive($default, $decoded);
        }
        return $this->cache[$collection] = $decoded;
    }

    public function save(string $collection, array $data): bool
    {
        $file = $this->path($collection);
        $tmp  = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false || @file_put_contents($tmp, $json, LOCK_EX) === false) {
            return false;
        }
        if (!@rename($tmp, $file)) {
            @unlink($tmp);
            return false;
        }
        $this->cache[$collection] = $data;
        return true;
    }

    public function appendAudit(string $user, string $action, string $ip): void
    {
        $logs = $this->get('audit');
        array_unshift($logs, ['time' => date('Y-m-d H:i:s'), 'user' => $user, 'action' => $action, 'ip' => $ip]);
        $this->save('audit', array_slice($logs, 0, 30));
    }

    public function exportAll(): array
    {
        $out = ['exported_at' => date('c'), 'data' => []];
        foreach (['settings', 'ranks', 'faq', 'votes', 'rules', 'legal'] as $col) {
            $out['data'][$col] = $this->get($col);
        }
        return $out;
    }

    public function resetToDefaults(): void
    {
        foreach (['settings', 'ranks', 'faq', 'votes', 'rules', 'legal'] as $col) {
            $file = $this->path($col);
            if (is_file($file)) @unlink($file);
            unset($this->cache[$col]);
        }
    }

    private function path(string $collection): string
    {
        return $this->dataDir . '/' . (preg_replace('/[^a-z0-9_-]/i', '', $collection) ?: 'data') . '.json';
    }
}
