<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class TemplateImagesResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\TemplateImage_ImportTemplateImageInput_template_image_import $body
     */
    public function import(array|\Easymailing\Sdk\Generated\Dto\TemplateImage_ImportTemplateImageInput_template_image_import $body): \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/template_images/actions/import', []), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/template_images/actions/import');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read::fromArray($data);
    }

    public function create(string $bytes, ?string $filename = null): \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/template_images', []), headers: $filename === null ? [] : ['X-File-Name' => rawurlencode($filename)], pathTemplate: '/template_images', bodyBytes: $bytes);
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\TemplateImage_template_image_read::fromArray($data);
    }

}
