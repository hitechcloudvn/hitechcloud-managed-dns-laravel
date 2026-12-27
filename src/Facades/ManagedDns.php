<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedDns\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\ManagedDns\ManagedDnsClient.
 *
 * @property-read \HiTechCloud\ManagedDns\Resources\ZonesResource $zones
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\ManagedDns\ManagedDnsClient
 */
final class ManagedDns extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-managed-dns';
    }

    /** The underlying client, for resource access: ManagedDns::client()->zones->... */
    public static function client(): \HiTechCloud\ManagedDns\ManagedDnsClient
    {
        /** @var \HiTechCloud\ManagedDns\ManagedDnsClient */
        return static::getFacadeRoot();
    }
}
