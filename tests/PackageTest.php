<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\ManagedDns\Tests;

use HiTechCloud\Laravel\ManagedDns\Console\EndpointsCommand;
use HiTechCloud\Laravel\ManagedDns\Facades\ManagedDns;
use HiTechCloud\ManagedDns\ManagedDnsClient;
use HiTechCloud\ManagedDns\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(ManagedDnsClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-managed-dns'));
        self::assertSame($client, ManagedDns::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        ManagedDns::client()->zones->listZones();
        self::assertSame('/v1/zones', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        ManagedDns::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(4, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:managed-dns:endpoints')
            ->expectsOutputToContain('/zones')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:managed-dns:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:managed-dns:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/managed-dns-laravel')->assertExitCode(0);
    }
}
