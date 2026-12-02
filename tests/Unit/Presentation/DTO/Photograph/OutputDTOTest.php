<?php

namespace App\Tests\Unit\Presentation\DTO\Photograph;

use App\Domain\Entity\Photograph;
use App\Domain\ValueObject\CreatedAt;
use App\Domain\ValueObject\Description;
use App\Domain\ValueObject\FilePath;
use App\Domain\ValueObject\Title;
use App\Domain\ValueObject\UpdatedAt;
use App\Domain\ValueObject\UUID;
use App\Presentation\DTO\Photograph\OutputDTO;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class OutputDTOTest extends TestCase
{
    #[Test]
    public function canCreate(): void
    {
        $uuid = 'ff86525d-fa45-436e-91f4-855cf6f137b6';
        $title = 'Awesome Title';
        $description = 'Awesome Description';
        $filePath = '/public/images/awesome_photograph.jpg';
        $createdAt = '2025-10-04 08:30:00';
        $updatedAt = '2025-10-04 08:30:00';

        $photograph = $this->createStub(Photograph::class);
        $photograph
            ->method('uuid')
            ->willReturn($this->createConfiguredStub(UUID::class, [
                '__toString' => $uuid,
            ]));

        $photograph
            ->method('title')
            ->willReturn($this->createConfiguredStub(Title::class, [
                '__toString' => $title,
            ]));

        $photograph
            ->method('description')
            ->willReturn($this->createConfiguredStub(Description::class, [
                '__toString' => $description,
            ]));

        $photograph
            ->method('filePath')
            ->willReturn($this->createConfiguredStub(FilePath::class, [
                '__toString' => $filePath,
            ]));

        $photograph
            ->method('createdAt')
            ->willReturn($this->createConfiguredStub(CreatedAt::class, [
                'format' => $createdAt,
            ]));

        $photograph
            ->method('updatedAt')
            ->willReturn($this->createConfiguredStub(UpdatedAt::class, [
                'format' => $updatedAt,
            ]));


        $outputDTO = OutputDTO::fromPhotograph($photograph);

        self::assertSame($outputDTO->uuid, $uuid);
        self::assertSame($outputDTO->title, $title);
        self::assertSame($outputDTO->description, $description);
        self::assertSame($outputDTO->filePath, $filePath);
        self::assertSame($outputDTO->createdAt, $createdAt);
        self::assertSame($outputDTO->updatedAt, $updatedAt);
    }
}
