# HiTechCloud Managed DNS cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Managed DNS](https://github.com/hitechcloudvn/hitechcloud-managed-dns-sdk) (`hitechcloud/managed-dns-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudManagedDns` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_MANAGED_DNS_URL` | Địa chỉ API (mặc định `https://dns-api.hitechcloud.vn/api/v1`) |
| `HITECHCLOUD_MANAGED_DNS_KEY` | Khoá API |
| `HITECHCLOUD_MANAGED_DNS_TIMEOUT`, `HITECHCLOUD_MANAGED_DNS_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\ManagedDns\Facades\ManagedDns;

$result = ManagedDns::client()->zones->listZones();
```

Lỗi là lớp con của `HiTechCloud\ManagedDns\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:managed-dns:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:managed-dns:endpoints   # liệt kê 4 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
