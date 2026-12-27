<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedDns;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\ManagedDns\ManagedDnsClient;
use HiTechCloud\ManagedDns\HttpSender;

/** Registers the HiTechCloud Managed DNS client, facade alias, commands. */
final class ManagedDnsServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-managed-dns';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-managed-dns.php';
    }

    protected function clientClass(): string
    {
        return ManagedDnsClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/managed-dns-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new ManagedDnsClient($options);
    }
}
