<?php

declare(strict_types=1);

namespace Phpolar\Http\Representations;

use PhpContrib\Http\Representation\RepresentationInterface;

final class HtmlRepresentation implements RepresentationInterface
{
    private readonly string $resource;
    private readonly MimeTypeEnum $mimeType;

    public function __construct(
        mixed $resource,
    ) {
        $this->mimeType = MimeTypeEnum::TextHtml;
        if (is_string($resource) === false) {
            throw new InvalidHtmlResponseException();
        }
        $this->resource = $resource;
    }

    public function getMimeType(): string
    {
        return $this->mimeType->value;
    }

    public function __toString(): string
    {
        return $this->resource;
    }
}
