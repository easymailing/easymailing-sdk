<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Tests\E2E;

final class AudiencesE2ETest extends E2EEnv
{
    public function testAudienceCreateUpdateAndList(): void
    {
        $em = $this->makeClient();

        $input = $this->audienceInput($em, 'audiences');
        $created = $em->audiences->create($input);

        self::assertNotNull($created->uuid);
        $uuid = $created->uuid;

        $fetched = $em->audiences->get($uuid);
        self::assertSame($uuid, $fetched->uuid);

        $input['description'] = 'Updated by SDK PHP E2E';
        $updated = $em->audiences->update($uuid, $input);
        self::assertSame($input['description'], $updated->description);

        $page = $em->audiences->list(['itemsPerPage' => 100]);
        $uuids = array_map(static fn($a) => $a->uuid, $page->data);
        self::assertContains($uuid, $uuids);
    }
}
