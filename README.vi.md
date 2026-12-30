<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Managed DNS cho Laravel: Quản lý zone và bản ghi DNS từ controller, lệnh Artisan của Laravel"></p>

# HiTechCloud Managed DNS cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Managed DNS. Gói đăng ký client PHP `hitechcloud/managed-dns-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-managed-dns-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-managed-dns-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói thêm gì vào Laravel: Liệt kê zone; Đọc zone; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-managed-dns-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-managed-dns-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/managed-dns-laravel)](https://packagist.org/packages/hitechcloud/managed-dns-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/managed-dns-sdk`](https://github.com/hitechcloudvn/hitechcloud-managed-dns-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/managed-dns-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-managed-dns.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\ManagedDns\ManagedDnsClient;
use HiTechCloud\Laravel\ManagedDns\Facades\ManagedDns;

$result = ManagedDns::client()->zones->listZones();

// hoặc inject client
public function show(ManagedDnsClient $client) { return $client->zones->listZones(); }
```

Lỗi là lớp con của `HiTechCloud\ManagedDns\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `zones` | 4 | Danh sách zone của khách mà token được xem; Chi tiết zone theo tên; Tạo/thay/xoá RRset; Kiểm tra quyền sở hữu zone đang chờ và kích hoạt nếu đạt |

Mỗi nhóm là một thuộc tính của client, ví dụ `ManagedDns::client()->zones`. `php artisan hitechcloud:managed-dns:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-managed-dns-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\ManagedDns\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
