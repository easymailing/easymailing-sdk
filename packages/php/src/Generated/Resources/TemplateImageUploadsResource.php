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

    public function update(string $token): \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/template_image_uploads/{token}', ['token' => $token]), pathTemplate: '/template_image_uploads/{token}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read::fromArray($data);
    }

}
