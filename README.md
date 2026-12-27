# HiTechCloud Managed DNS for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Managed DNS PHP SDK](https://github.com/hitechcloudvn/hitechcloud-managed-dns-sdk) (`hitechcloud/managed-dns-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-managed-dns-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-managed-dns-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/managed-dns-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-managed-dns-config
```

The service provider and the `HiTechCloudManagedDns` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_MANAGED_DNS_URL` | API base URL (default `https://dns-api.hitechcloud.vn/api/v1`) |
| `HITECHCLOUD_MANAGED_DNS_KEY` | API key |
| `HITECHCLOUD_MANAGED_DNS_TIMEOUT`, `HITECHCLOUD_MANAGED_DNS_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\ManagedDns\ManagedDnsClient;
use HiTechCloud\Laravel\ManagedDns\Facades\ManagedDns;

$result = ManagedDns::client()->zones->listZones();

// or inject the client
public function show(ManagedDnsClient $client) { return $client->zones->listZones(); }
```

Errors are `HiTechCloud\ManagedDns\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Artisan

```bash
php artisan hitechcloud:managed-dns:ping        # check configuration and connectivity
php artisan hitechcloud:managed-dns:endpoints   # list the 4 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\ManagedDns\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).
