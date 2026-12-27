<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Sender;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Sender\SenderClient;
use HiTechCloud\Sender\HttpSender;

/** Registers the HiTechCloud Sender client, facade alias, commands and webhook middleware. */
final class SenderServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-sender';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-sender.php';
    }

    protected function clientClass(): string
    {
        return SenderClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/sender-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new SenderClient($options);
    }

    public function boot(): void
    {
        parent::boot();
        $this->app->make('router')->aliasMiddleware('hitechcloud.sender.webhook', Http\VerifyWebhookSignature::class);
    }
}
