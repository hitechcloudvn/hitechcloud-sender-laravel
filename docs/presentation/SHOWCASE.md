<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Sender for Laravel"></p>

# HiTechCloud Sender for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Send mail and receive verified delivery events in Laravel.

Download: [PowerPoint](hitechcloud-sender-laravel-en.pptx) · [PDF](hitechcloud-sender-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| Bounces stay unread in a mailbox | The webhook route updates the user when an address bounces |
| Each webhook route repeats the signature check | The middleware rejects a wrong signature before your code runs |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="Send with a key; Templates; Client from the container; One config file; Webhook middleware; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Receive events">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/sender-laravel | This package: provider, facade, config file and commands |
| hitechcloud/sender-sdk | PHP client with 44 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-sender.php | Published configuration, every value can come from .env |
| hitechcloud.sender.webhook | Route middleware that verifies webhook signatures |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/sender-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-sender-config

# .env
HITECHCLOUD_SENDER_KEY=...
HITECHCLOUD_SENDER_WEBHOOK_SECRET=...

php artisan hitechcloud:sender:ping
php artisan hitechcloud:sender:endpoints
```

## Limits to plan for

- **Consent is required.** Marketing mail without consent is not allowed; bought lists must not be imported
- **Campaigns are irreversible once sent.** scheduleCampaign is marked as dangerous: send a test first
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-sender-laravel-en.pdf)
