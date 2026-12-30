<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Managed DNS for Laravel: Manage DNS zones and records from Laravel controllers and commands"></p>

# HiTechCloud Managed DNS for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Managed DNS. It registers the PHP client `hitechcloud/managed-dns-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-managed-dns-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-managed-dns-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the package adds to Laravel: List zones; Read a zone; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-managed-dns-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-managed-dns-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/managed-dns-laravel)](https://packagist.org/packages/hitechcloud/managed-dns-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/managed-dns-sdk`](https://github.com/hitechcloudvn/hitechcloud-managed-dns-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/managed-dns-laravel) and is discovered automatically by Laravel:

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

Other keys in `config/hitechcloud-managed-dns.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\ManagedDns\ManagedDnsClient;
use HiTechCloud\Laravel\ManagedDns\Facades\ManagedDns;

$result = ManagedDns::client()->zones->listZones();

// or inject the client
public function show(ManagedDnsClient $client) { return $client->zones->listZones(); }
```

Errors are `HiTechCloud\ManagedDns\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `zones` | 4 | List the customer's zones visible to the token; Zone detail by name; Create/replace/delete RRsets; Check ownership of a pending zone and activate it on success |

Each group is a property of the client, for example `ManagedDns::client()->zones`. `php artisan hitechcloud:managed-dns:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-managed-dns-sdk#readme).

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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
