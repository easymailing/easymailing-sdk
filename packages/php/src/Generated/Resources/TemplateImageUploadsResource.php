<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class TemplateImageUploadsResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    public function update(string $token, string $bytes): \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read
    {
        if (!preg_match('/^[A-Za-z0-9_-]+$/D', $token)) {
            throw new \InvalidArgumentException('Invalid upload token');
        }
        $result = $this->client->request('PUT', $this->resolvePath('/template_image_uploads/{token}', ['token' => $token]), pathTemplate: '/template_image_uploads/{token}', bodyBytes: $bytes, singleUseLink: true);
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read::fromArray($data);
    }

}
