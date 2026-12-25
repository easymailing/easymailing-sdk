<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class TemplateImageUploadLinksResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\TemplateImageUploadLink_CreateTemplateImageUploadLinkInput_template_image_upload_link_write $body
     */
    public function create(array|\Easymailing\Sdk\Generated\Dto\TemplateImageUploadLink_CreateTemplateImageUploadLinkInput_template_image_upload_link_write $body): \Easymailing\Sdk\Generated\Dto\TemplateImageUploadLink_template_image_upload_link_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/template_image_upload_links', []), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/template_image_upload_links');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\TemplateImageUploadLink_template_image_upload_link_read::fromArray($data);
    }

}
