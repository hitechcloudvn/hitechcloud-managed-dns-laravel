<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedDns\Console;

use Illuminate\Console\Command;
use HiTechCloud\ManagedDns\ManagedDnsClient;
use HiTechCloud\ManagedDns\Exception\ApiError;

/** Checks connectivity and credentials by calling listZones (GET /zones). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:managed-dns:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Managed DNS';

    public function handle(ManagedDnsClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->zones->listZones();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /zones');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
