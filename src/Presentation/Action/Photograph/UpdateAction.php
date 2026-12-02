<?php

namespace App\Presentation\Action\Photograph;

use App\Application\Commands\Photograph\UpdateCommand;
use App\Domain\Entity\Photograph;
use App\Presentation\DTO\Photograph\OutputDTO;
use App\Presentation\DTO\Photograph\UpdateInputDTO;
use App\Presentation\Response\JsonErrorResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UpdateAction
{
    public function __construct(
        private MessageBusInterface $bus,
        private ValidatorInterface $validator,
    ) {}

    public function __invoke(
        Photograph $photograph,
        #[MapRequestPayload] UpdateInputDTO $dto
    ): JsonResponse {

        $updateCommand = new UpdateCommand(
            photograph: $photograph,
            title: $dto->title(),
            description: $dto->description(),
        );

        $violations = $this->validator->validate($updateCommand);
        if (count($violations) > 0) {
            return JsonErrorResponse::fromViolations($violations);
        }

        $envelope = $this->bus->dispatch($updateCommand);
        $photograph = $envelope->last(HandledStamp::class)?->getResult();

        return new JsonResponse(OutputDTO::fromPhotograph($photograph));
    }
}
