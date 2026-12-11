<?php
declare(strict_types=1);

namespace App\Services;

final class MinecraftPinger
{
    private string $cacheFile;

    public function __construct(
        private string $host,
        private int $port = 25565,
        private string $fallbackVersion = '1.21.X',
        private int $ttl = 45,
        ?string $cacheDir = null
    ) {
        $dir = $cacheDir ? rtrim($cacheDir, '/') : rtrim(sys_get_temp_dir(), '/\\');
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        $this->cacheFile = $dir . '/mc_ping_' . md5($host . ':' . $port) . '.json';
    }

    public function status(bool $forceRefresh = false): array
    {
        $cached = $this->readCache();
        if (!$forceRefresh && $cached !== null && (time() - (int)($cached['updated_at'] ?? 0)) < $this->ttl) {
            $cached['cached'] = true;
            return $cached;
        }

        $fresh = $this->pingDirect() ?? $this->pingHttpFallback();
        if ($fresh !== null) {
            $this->writeCache($fresh);
            $fresh['cached'] = false;
            return $fresh;
        }
        if ($cached !== null) {
            $cached['cached'] = true;
            return $cached;
        }

        return [
            'online'     => false,
            'players'    => ['online' => 0, 'max' => 0],
            'version'    => $this->fallbackVersion,
            'latency_ms' => null,
            'source'     => 'offline',
            'updated_at' => time(),
            'cached'     => false,
        ];
    }

    public function clearCache(): void
    {
        if (is_file($this->cacheFile)) @unlink($this->cacheFile);
    }

    private function pingDirect(): ?array
    {
        if (!function_exists('fsockopen')) return null;

        [$connectHost, $connectPort] = $this->resolveSrv($this->host, $this->port);
        $start = microtime(true);
        $socket = @fsockopen($connectHost, $connectPort, $errno, $errstr, 2.0);
        if (!is_resource($socket)) return null;

        $latency = (int)round((microtime(true) - $start) * 1000);
        stream_set_timeout($socket, 2, 0);

        try {
            $data = "\x00" . $this->packVarInt(767) . $this->packVarInt(strlen($this->host)) . $this->host . pack('n', $connectPort) . "\x01";
            fwrite($socket, $this->packVarInt(strlen($data)) . $data . "\x01\x00");

            $packetLen = $this->readVarInt($socket);
            if ($packetLen === null || $packetLen < 3 || $this->readVarInt($socket) !== 0) return null;

            $jsonLen = $this->readVarInt($socket);
            if ($jsonLen === null || $jsonLen <= 0 || $jsonLen > 524288) return null;

            $json = '';
            while (strlen($json) < $jsonLen && !feof($socket)) {
                $chunk = fread($socket, $jsonLen - strlen($json));
                if ($chunk === false || $chunk === '') break;
                $json .= $chunk;
            }

            $decoded = json_decode($json, true);
            if (!is_array($decoded)) return null;

            return [
                'online'     => true,
                'players'    => ['online' => (int)($decoded['players']['online'] ?? 0), 'max' => (int)($decoded['players']['max'] ?? 0)],
                'version'    => $this->cleanVersion((string)($decoded['version']['name'] ?? '')),
                'latency_ms' => $latency,
                'source'     => 'tcp',
                'updated_at' => time(),
            ];
        } finally {
            fclose($socket);
        }
    }

    private function pingHttpFallback(): ?array
    {
        $url = 'https://api.mcsrvstat.us/3/' . rawurlencode($this->host);
        $raw = null;
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 3, CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_USERAGENT => 'KindRed-Web/1.0']);
            $res = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if (is_string($res) && $code === 200) $raw = $res;
        } else {
            $res = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 3, 'user_agent' => 'KindRed-Web/1.0']]));
            if (is_string($res)) $raw = $res;
        }
        if ($raw === null) return null;

        $data = json_decode($raw, true);
        if (!is_array($data)) return null;
        $online = (bool)($data['online'] ?? false);

        return [
            'online'     => $online,
            'players'    => ['online' => (int)($data['players']['online'] ?? 0), 'max' => (int)($data['players']['max'] ?? 0)],
            'version'    => $online ? $this->cleanVersion((string)($data['version'] ?? '')) : $this->fallbackVersion,
            'latency_ms' => null,
            'source'     => 'api',
            'updated_at' => time(),
        ];
    }

    private function resolveSrv(string $host, int $port): array
    {
        if (filter_var($host, FILTER_VALIDATE_IP) || !function_exists('dns_get_record')) return [$host, $port];
        $records = @dns_get_record('_minecraft._tcp.' . $host, DNS_SRV);
        if (is_array($records) && !empty($records[0]['target']) && !empty($records[0]['port'])) {
            return [(string)$records[0]['target'], (int)$records[0]['port']];
        }
        return [$host, $port];
    }

    private function cleanVersion(string $ver): string
    {
        $clean = preg_replace('/§[0-9a-fk-or]/i', '', trim($ver)) ?: '';
        return ($clean === '' || strlen($clean) > 22) ? $this->fallbackVersion : $clean;
    }

    private function packVarInt(int $val): string
    {
        $out = '';
        while (true) {
            if (($val & ~0x7F) === 0) return $out . chr($val);
            $out .= chr(($val & 0x7F) | 0x80);
            $val >>= 7;
        }
    }

    private function readVarInt($socket): ?int
    {
        $res = 0; $shift = 0;
        while (true) {
            $b = fgetc($socket);
            if ($b === false) return null;
            $ord = ord($b);
            $res |= ($ord & 0x7F) << $shift;
            if (($ord & 0x80) === 0) return $res;
            $shift += 7;
            if ($shift > 35) return null;
        }
    }

    private function readCache(): ?array
    {
        if (!is_file($this->cacheFile)) return null;
        $d = json_decode((string)@file_get_contents($this->cacheFile), true);
        return is_array($d) ? $d : null;
    }

    private function writeCache(array $payload): void
    {
        @file_put_contents($this->cacheFile, json_encode($payload, JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
}
