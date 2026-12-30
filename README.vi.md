<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Sender cho Laravel: Gửi thư và nhận sự kiện gửi thư đã kiểm chữ ký trong Laravel"></p>

# HiTechCloud Sender cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Sender. Gói đăng ký client PHP `hitechcloud/sender-sdk` vào container, kèm tệp cấu hình, facade, middleware webhook và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-sender-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-sender-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Có gì sau lệnh composer require: Gửi có chống trùng; Mẫu thư; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-sender-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-sender-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/sender-laravel)](https://packagist.org/packages/hitechcloud/sender-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/sender-sdk`](https://github.com/hitechcloudvn/hitechcloud-sender-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/sender-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-sender.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Sender\SenderClient;
use HiTechCloud\Laravel\Sender\Facades\Sender;

$result = Sender::client()->messages->listMessages();

// hoặc inject client
public function show(SenderClient $client) { return $client->messages->listMessages(); }
```

Lỗi là lớp con của `HiTechCloud\Sender\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `send` | 2 | Gửi thư giao dịch tới 1..max_recipients người nhận; Bí danh của POST /send |
| `messages` | 2 | Danh sách thư đã gửi; Chi tiết một thư kèm dòng sự kiện |
| `events` | 1 | Danh sách sự kiện giao nhận |
| `stats` | 1 | Thống kê theo ngày |
| `domains` | 6 | Danh sách tên miền gửi/nhận kèm bản ghi DNS cần tạo; Thêm tên miền; Chi tiết tên miền và trạng thái xác minh; Bật/tắt nhận thư đến cho tên miền |
| `suppressions` | 3 | Danh sách địa chỉ bị chặn gửi; Thêm địa chỉ vào danh sách chặn; Gỡ địa chỉ khỏi danh sách chặn |
| `webhooks` | 5 | Danh sách webhook kèm số lần giao; Tạo webhook; Gỡ webhook; Gửi ngay sự kiện webhook.test có ký và trả kết quả HTTP |
| `templates` | 4 | Danh sách mẫu thư; Tạo mẫu thư; Tạo hoặc thay mẫu thư theo id; Xoá mẫu thư |
| `inbound` | 5 | Danh sách quy tắc định tuyến thư đến; Tạo quy tắc thư đến cho tên miền nhận đã xác minh; Xoá quy tắc thư đến; Danh sách thư đến đã nhận |
| `account` | 1 | Thông tin tài khoản |
| `marketing` | 14 | Danh sách list marketing; Tạo list marketing; Danh sách liên hệ; Thêm/cập nhật liên hệ vào list kèm bằng chứng đồng ý |

Mỗi nhóm là một thuộc tính của client, ví dụ `Sender::client()->send`. `php artisan hitechcloud:sender:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-sender-sdk/blob/main/README.vi.md).

## Webhook

```php
Route::post('/webhooks/sender', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.sender.webhook');
```

Bỏ route này khỏi kiểm tra CSRF. Chữ ký sai trả `401 {"ok":false,"error":"invalid_signature"}` và code của bạn không chạy.

Sự kiện: `email.accepted`, `email.delivered`, `email.deferred`, `email.bounced`, `email.complained`, `email.suppressed`, `email.opened`, `email.clicked`, `email.unsubscribed`, `email.failed`, `inbound.received`, `webhook.test`.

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Sender\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
