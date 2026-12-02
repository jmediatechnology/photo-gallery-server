<?php

namespace App\Presentation\DTO\Photograph;

use App\Domain\Entity\Photograph;

class OutputDTO
{
    public function __construct(
        public string $uuid,
        public string $title,
        public ?string $description,
        public string $filePath,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }

    public static function fromPhotograph(Photograph $photograph): self
    {
        return new self(
            uuid: $photograph->uuid()?->__toString(),
            title: $photograph->title()->__toString(),
            description: $photograph->description()?->__toString(),
            filePath: $photograph->filePath()->__toString(),
            createdAt: $photograph->createdAt()->format('Y-m-d H:i:s'),
            updatedAt: $photograph->updatedAt()->format('Y-m-d H:i:s'),
        );
    }
}
