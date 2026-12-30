<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Managed DNS for Laravel"></p>

# HiTechCloud Managed DNS for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Manage DNS zones and records from Laravel controllers and commands.

Download: [PowerPoint](hitechcloud-managed-dns-laravel-en.pptx) · [PDF](hitechcloud-managed-dns-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| New tenants wait for a manual DNS record | The tenant job adds the record when the account is created |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |
| Nobody knows if the settings on the new server are right | hitechcloud:managed-dns:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="List zones; Read a zone; Client from the container; One config file; Typed exceptions; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/managed-dns-laravel | This package: provider, facade, config file and commands |
| hitechcloud/managed-dns-sdk | PHP client with 4 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-managed-dns.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/managed-dns-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-managed-dns-config

# .env
HITECHCLOUD_MANAGED_DNS_KEY=...

php artisan hitechcloud:managed-dns:ping
php artisan hitechcloud:managed-dns:endpoints
```

## Keep in mind

- **Replace means replace.** A record set is written as a whole: include the values you want to keep
- **Limit per token.** 120 requests per minute; use one call with many record sets for large changes
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-managed-dns-laravel-en.pdf)
