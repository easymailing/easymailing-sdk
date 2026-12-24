<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Tests\E2E;

use Easymailing\Sdk\Easymailing;
use PHPUnit\Framework\TestCase;

abstract class E2EEnv extends TestCase
{
    /**
     * The suite requires a disposable account. The API has no audience delete operation.
     * @return array<string, mixed>
     */
    protected function audienceInput(Easymailing $em, string $title): array
    {
        foreach ($em->senders->list(['itemsPerPage' => 100])->data as $sender) {
            if ($sender->confirmed && $sender->iri !== null) {
                return [
                    'title' => 'e2e-' . $title . '-' . time(),
                    'description' => 'Created by the PHP SDK E2E suite',
                    'currency' => 'EUR',
                    'timezone' => 'Europe/Madrid',
                    'preferences' => ['from_name' => 'QA', 'from_email' => $sender->iri, 'reply_to' => $sender->iri],
                    'list_gdpr' => ['enabled' => false],
                ];
            }
        }
        self::fail('The E2E account needs a confirmed sender.');
    }

    protected function makeClient(): Easymailing
    {
        $baseUrl = getenv('INTEGRATION_BASE_URL') ?: '';
        $apiKey = getenv('INTEGRATION_API_KEY') ?: '';
        if ($baseUrl === '' || $apiKey === '') {
            $this->markTestSkipped('E2E not configured (INTEGRATION_BASE_URL + INTEGRATION_API_KEY required)');
        }
        return new Easymailing(
            apiKey: $apiKey,
            baseUrl: $baseUrl,
            maxRetries: 0,
        );
    }
}
