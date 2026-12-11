<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Services\DataStore;
use App\Services\MinecraftPinger;

final class ApiController
{
    public function __construct(private DataStore $store) {}

    public function status(): void
    {
        $settings = $this->store->get('settings');
        $pinger = new MinecraftPinger(
            (string)($settings['ip'] ?? 'kindred.imba.land'),
            (int)($settings['port'] ?? 25565),
            (string)($settings['version'] ?? '1.21.X'),
            (int)($settings['status_cache_ttl'] ?? 45),
            BASE_PATH . '/storage/cache'
        );
        Response::json($pinger->status(), 200, 25);
    }
}
