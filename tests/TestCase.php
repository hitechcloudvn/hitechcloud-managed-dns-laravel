<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedDns\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\ManagedDns\Facades\ManagedDns;
use HiTechCloud\Laravel\ManagedDns\ManagedDnsServiceProvider;
use HiTechCloud\ManagedDns\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\ManagedDns\ManagedDnsClient::class);
        ManagedDns::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, ManagedDnsServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudManagedDns' => ManagedDns::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-managed-dns.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-managed-dns.key', 'test_key');
    }
}
