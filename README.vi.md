# HiTechCloud Sender cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Sender](https://github.com/hitechcloudvn/hitechcloud-sender-sdk) (`hitechcloud/sender-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-sender-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-sender-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/sender-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-sender-config
```

Service provider và facade `HiTechCloudSender` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_SENDER_URL` | Địa chỉ API (mặc định `https://api-sender.hitechcloud.vn/v1`) |
| `HITECHCLOUD_SENDER_KEY` | Khoá API |
| `HITECHCLOUD_SENDER_WEBHOOK_SECRET` | Secret ký webhook |
| `HITECHCLOUD_SENDER_WEBHOOK_TOLERANCE` | Độ trễ tối đa của webhook, giây (mặc định 300) |
| `HITECHCLOUD_SENDER_TIMEOUT`, `HITECHCLOUD_SENDER_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Sender\Facades\Sender;

$result = Sender::client()->messages->listMessages();
```

Lỗi là lớp con của `HiTechCloud\Sender\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Webhook

Gắn middleware `hitechcloud.sender.webhook` vào route nhận webhook (bỏ route khỏi CSRF). Sự kiện đã xác minh nằm ở `$request->attributes->get('hitechcloud_webhook')`; chữ ký sai trả `401 {"ok":false,"error":"invalid_signature"}`.

## Lệnh Artisan

```bash
php artisan hitechcloud:sender:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:sender:endpoints   # liệt kê 44 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
