<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Sender for Laravel: Send mail and receive verified delivery events in Laravel"></p>

# HiTechCloud Sender for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Sender. It registers the PHP client `hitechcloud/sender-sdk` in the container and adds a config file, a facade, webhook middleware and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-sender-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-sender-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What you get after composer require: Send with a key; Templates; Client from the container; One config file; Webhook middleware; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Receive events"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-sender-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-sender-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/sender-laravel)](https://packagist.org/packages/hitechcloud/sender-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/sender-sdk`](https://github.com/hitechcloudvn/hitechcloud-sender-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/sender-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/sender-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-sender-config
```

The service provider and the `HiTechCloudSender` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_SENDER_URL` | API base URL (default `https://api-sender.hitechcloud.vn/v1`) |
| `HITECHCLOUD_SENDER_KEY` | API key |
| `HITECHCLOUD_SENDER_WEBHOOK_SECRET` | Webhook signing secret |
| `HITECHCLOUD_SENDER_WEBHOOK_TOLERANCE` | Maximum webhook age in seconds (default 300) |
| `HITECHCLOUD_SENDER_TIMEOUT`, `HITECHCLOUD_SENDER_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-sender.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Sender\SenderClient;
use HiTechCloud\Laravel\Sender\Facades\Sender;

$result = Sender::client()->messages->listMessages();

// or inject the client
public function show(SenderClient $client) { return $client->messages->listMessages(); }
```

Errors are `HiTechCloud\Sender\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `send` | 2 | Send a transactional email to 1..max_recipients recipients; Alias of POST /send |
| `messages` | 2 | List sent messages; Get one message with its event timeline |
| `events` | 1 | List delivery events |
| `stats` | 1 | Daily aggregated statistics |
| `domains` | 6 | List sending/inbound domains with required DNS records; Add a domain; Get a domain and its verification state; Enable/disable inbound mail on a domain |
| `suppressions` | 3 | List suppressed addresses; Add an address to the suppression list; Remove an address from the suppression list |
| `webhooks` | 5 | List webhooks with delivery counters; Create a webhook; Remove a webhook; Send a signed webhook.test event now and return the HTTP result |
| `templates` | 4 | List templates; Create a template; Create or replace a template with the given id; Delete a template |
| `inbound` | 5 | List inbound routing rules; Create an inbound route for a verified inbound domain; Delete an inbound route; List received inbound messages |
| `account` | 1 | Account details |
| `marketing` | 14 | List marketing lists; Create a marketing list; List contacts; Add or update a contact in a list with consent evidence |

Each group is a property of the client, for example `Sender::client()->send`. `php artisan hitechcloud:sender:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-sender-sdk#readme).

## Webhooks

```php
Route::post('/webhooks/sender', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.sender.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

Events: `email.accepted`, `email.delivered`, `email.deferred`, `email.bounced`, `email.complained`, `email.suppressed`, `email.opened`, `email.clicked`, `email.unsubscribed`, `email.failed`, `inbound.received`, `webhook.test`.

## Artisan

```bash
php artisan hitechcloud:sender:ping        # check configuration and connectivity
php artisan hitechcloud:sender:endpoints   # list the 44 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Sender\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
