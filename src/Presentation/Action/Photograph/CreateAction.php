<?php

namespace App\Presentation\Action\Photograph;

use App\Application\Commands\Photograph\CreateCommand;
use App\Domain\Entity\Photograph;
use App\Presentation\DTO\Photograph\InputDTO;
use App\Presentation\DTO\Photograph\OutputDTO;
use App\Presentation\Response\JsonErrorResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[IsGranted('ROLE_ADMIN', statusCode: 423)]
class CreateAction
{
    public function __construct(
        private MessageBusInterface $bus,
        private ValidatorInterface $validator,
    ) {}


    /**
     * @throws ExceptionInterface
     * @throws HttpException
     */
    public function __invoke(InputDTO $dto): JsonResponse
    {
        $createCommand = new CreateCommand(
            uuid: $dto->uuid(),
            title: $dto->title(),
            description: $dto->description(),
            file: $dto->file(),
        );

        $violations = $this->validator->validate($createCommand);
        if (count($violations) > 0) {
            return JsonErrorResponse::fromViolations($violations);
        }

        $envelope = $this->bus->dispatch($createCommand);
        $photograph = $envelope->last(HandledStamp::class)?->getResult();

        if (!$photograph instanceof Photograph) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, 'Something went wrong while creating the photograph.');
        }

        return new JsonResponse(OutputDTO::fromPhotograph($photograph));
    }
}
