<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedDns\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Managed DNS endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/zones', 'zones->listZones()', ''],
        ['GET', '/zones/{zone}', 'zones->getZone()', ''],
        ['PATCH', '/zones/{zone}/rrsets', 'zones->patchRrsets()', ''],
        ['POST', '/zones/{zone}/verify', 'zones->verifyZone()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:managed-dns:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Managed DNS API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudManagedDns::client()->...');

        return self::SUCCESS;
    }
}
