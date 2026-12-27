# HiTechCloud Sender for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Sender PHP SDK](https://github.com/hitechcloudvn/hitechcloud-sender-sdk) (`hitechcloud/sender-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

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

The service provider and the `HiTechCloudSender` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_SENDER_URL` | API base URL (default `https://api-sender.hitechcloud.vn/v1`) |
| `HITECHCLOUD_SENDER_KEY` | API key |
| `HITECHCLOUD_SENDER_WEBHOOK_SECRET` | Webhook signing secret |
| `HITECHCLOUD_SENDER_WEBHOOK_TOLERANCE` | Maximum webhook age in seconds (default 300) |
| `HITECHCLOUD_SENDER_TIMEOUT`, `HITECHCLOUD_SENDER_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\Sender\SenderClient;
use HiTechCloud\Laravel\Sender\Facades\Sender;

$result = Sender::client()->messages->listMessages();

// or inject the client
public function show(SenderClient $client) { return $client->messages->listMessages(); }
```

Errors are `HiTechCloud\Sender\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Webhooks

```php
Route::post('/webhooks/sender', function (Illuminate\Http\Request $request) {
    $event = $request->attributes->get('hitechcloud_webhook');
    // ...
    return response()->json(['ok' => true]);
})->middleware('hitechcloud.sender.webhook');
```

Exclude the route from CSRF protection. Invalid signatures get `401 {"ok":false,"error":"invalid_signature"}`.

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
