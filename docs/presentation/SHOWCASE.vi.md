<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Sender cho Laravel"></p>

# Showcase: HiTechCloud Sender cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Gửi thư và nhận sự kiện gửi thư đã kiểm chữ ký trong Laravel.

Tải về: [PowerPoint](hitechcloud-sender-laravel-vi.pptx) · [PDF](hitechcloud-sender-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| Thư bị trả lại nằm im trong hộp thư | Route webhook cập nhật người dùng khi địa chỉ bị trả lại |
| Route webhook nào cũng phải tự kiểm chữ ký | Middleware chặn chữ ký sai trước khi code của bạn chạy |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="Gửi có chống trùng; Mẫu thư; Client lấy từ container; Một tệp cấu hình; Middleware webhook; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Nhận sự kiện">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/sender-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/sender-sdk | Client PHP với 44 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-sender.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| hitechcloud.sender.webhook | Middleware cho route, kiểm chữ ký webhook |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/sender-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-sender-config

# .env
HITECHCLOUD_SENDER_KEY=...
HITECHCLOUD_SENDER_WEBHOOK_SECRET=...

php artisan hitechcloud:sender:ping
php artisan hitechcloud:sender:endpoints
```

## Giới hạn cần tính trước

- **Phải có đồng ý.** Không được gửi quảng cáo khi chưa có đồng ý; không nhập danh sách mua
- **Chiến dịch gửi rồi không thu lại.** scheduleCampaign được đánh dấu nguy hiểm: hãy gửi thử trước
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-sender-laravel-vi.pdf)
