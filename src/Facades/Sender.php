<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Sender\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Sender\SenderClient.
 *
 * @property-read \HiTechCloud\Sender\Resources\SendResource $send
 * @property-read \HiTechCloud\Sender\Resources\MessagesResource $messages
 * @property-read \HiTechCloud\Sender\Resources\EventsResource $events
 * @property-read \HiTechCloud\Sender\Resources\StatsResource $stats
 * @property-read \HiTechCloud\Sender\Resources\DomainsResource $domains
 * @property-read \HiTechCloud\Sender\Resources\SuppressionsResource $suppressions
 * @property-read \HiTechCloud\Sender\Resources\WebhooksResource $webhooks
 * @property-read \HiTechCloud\Sender\Resources\TemplatesResource $templates
 * @property-read \HiTechCloud\Sender\Resources\InboundResource $inbound
 * @property-read \HiTechCloud\Sender\Resources\AccountResource $account
 * @property-read \HiTechCloud\Sender\Resources\MarketingResource $marketing
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Sender\SenderClient
 */
final class Sender extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-sender';
    }

    /** The underlying client, for resource access: Sender::client()->send->... */
    public static function client(): \HiTechCloud\Sender\SenderClient
    {
        /** @var \HiTechCloud\Sender\SenderClient */
        return static::getFacadeRoot();
    }
}
