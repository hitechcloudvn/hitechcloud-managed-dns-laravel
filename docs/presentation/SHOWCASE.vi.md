<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Managed DNS cho Laravel"></p>

# Showcase: HiTechCloud Managed DNS cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Quản lý zone và bản ghi DNS từ controller, lệnh Artisan của Laravel.

Tải về: [PowerPoint](hitechcloud-managed-dns-laravel-vi.pptx) · [PDF](hitechcloud-managed-dns-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| Khách mới phải chờ thêm bản ghi DNS bằng tay | Job tạo khách tự thêm bản ghi khi mở tài khoản |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:managed-dns:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Liệt kê zone; Đọc zone; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/managed-dns-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/managed-dns-sdk | Client PHP với 4 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-managed-dns.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/managed-dns-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-managed-dns-config

# .env
HITECHCLOUD_MANAGED_DNS_KEY=...

php artisan hitechcloud:managed-dns:ping
php artisan hitechcloud:managed-dns:endpoints
```

## Cần lưu ý

- **Thay là thay toàn bộ.** RRset được ghi nguyên cả bộ: hãy gửi kèm các giá trị muốn giữ
- **Giới hạn theo token.** 120 yêu cầu mỗi phút; thay đổi lớn nên gộp nhiều RRset vào một lời gọi
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-managed-dns-laravel-vi.pdf)
