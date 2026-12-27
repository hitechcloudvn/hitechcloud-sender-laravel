<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Sender\Console;

use Illuminate\Console\Command;
use HiTechCloud\Sender\SenderClient;
use HiTechCloud\Sender\Exception\ApiError;

/** Checks connectivity and credentials by calling listMessages (GET /messages). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:sender:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Sender';

    public function handle(SenderClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->messages->listMessages();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /messages');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
