<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Sender\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Sender endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['POST', '/send', 'send->sendEmail()', ''],
        ['POST', '/emails', 'send->sendEmailAlias()', ''],
        ['GET', '/messages', 'messages->listMessages()', ''],
        ['GET', '/messages/{id}', 'messages->getMessage()', ''],
        ['GET', '/events', 'events->listEvents()', ''],
        ['GET', '/stats', 'stats->getStats()', ''],
        ['GET', '/domains', 'domains->listDomains()', ''],
        ['POST', '/domains', 'domains->createDomain()', ''],
        ['GET', '/domains/{id}', 'domains->getDomain()', ''],
        ['PATCH', '/domains/{id}', 'domains->updateDomain()', ''],
        ['DELETE', '/domains/{id}', 'domains->deleteDomain()', ''],
        ['POST', '/domains/{id}/verify', 'domains->verifyDomain()', ''],
        ['GET', '/suppressions', 'suppressions->listSuppressions()', ''],
        ['POST', '/suppressions', 'suppressions->addSuppression()', ''],
        ['DELETE', '/suppressions/{email}', 'suppressions->removeSuppression()', ''],
        ['GET', '/webhooks', 'webhooks->listWebhooks()', ''],
        ['POST', '/webhooks', 'webhooks->createWebhook()', ''],
        ['DELETE', '/webhooks/{id}', 'webhooks->deleteWebhook()', ''],
        ['POST', '/webhooks/{id}/test', 'webhooks->testWebhook()', ''],
        ['GET', '/webhooks/{id}/deliveries', 'webhooks->listWebhookDeliveries()', ''],
        ['GET', '/templates', 'templates->listTemplates()', ''],
        ['POST', '/templates', 'templates->createTemplate()', ''],
        ['PUT', '/templates/{id}', 'templates->updateTemplate()', ''],
        ['DELETE', '/templates/{id}', 'templates->deleteTemplate()', ''],
        ['GET', '/routes', 'inbound->listInboundRoutes()', ''],
        ['POST', '/routes', 'inbound->createInboundRoute()', ''],
        ['DELETE', '/routes/{id}', 'inbound->deleteInboundRoute()', ''],
        ['GET', '/inbound', 'inbound->listInboundMessages()', ''],
        ['GET', '/inbound/{id}/raw', 'inbound->getInboundRaw()', ''],
        ['GET', '/account', 'account->getAccount()', ''],
        ['GET', '/lists', 'marketing->listLists()', ''],
        ['POST', '/lists', 'marketing->createList()', ''],
        ['GET', '/contacts', 'marketing->listContacts()', ''],
        ['POST', '/contacts', 'marketing->createContact()', ''],
        ['POST', '/contacts/import', 'marketing->importContacts()', ''],
        ['DELETE', '/contacts/{id}', 'marketing->deleteContact()', ''],
        ['GET', '/contacts/{id}/consent', 'marketing->getContactConsent()', ''],
        ['GET', '/campaigns', 'marketing->listCampaigns()', ''],
        ['POST', '/campaigns', 'marketing->createCampaign()', ''],
        ['GET', '/campaigns/{id}', 'marketing->getCampaign()', ''],
        ['PUT', '/campaigns/{id}', 'marketing->updateCampaign()', ''],
        ['POST', '/campaigns/{id}/schedule', 'marketing->scheduleCampaign()', 'dangerous'],
        ['POST', '/campaigns/{id}/cancel', 'marketing->cancelCampaign()', ''],
        ['POST', '/campaigns/{id}/test', 'marketing->testCampaign()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:sender:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Sender API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudSender::client()->...');

        return self::SUCCESS;
    }
}
