<?php

namespace App\Presentation\Action\Photograph;

use App\Domain\Entity\Photograph;
use App\Presentation\DTO\Photograph\OutputDTO;
use Symfony\Component\HttpFoundation\JsonResponse;

class GetOneAction
{
    public function __invoke(Photograph $photograph): JsonResponse
    {
        return new JsonResponse(OutputDTO::fromPhotograph($photograph));
    }
}
