<?php

namespace App\Presentation\Action\Photograph;

use App\Application\Query\Photograph\GenerateDescriptionForKnownPhotographUuidQuery;
use App\Presentation\DTO\Photograph\UuidInputDTO;
use App\Presentation\Response\JsonErrorResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[IsGranted('ROLE_ADMIN', statusCode: 423)]
class GenerateDescriptionAction
{
    public function __construct(
        private MessageBusInterface $bus,
        private ValidatorInterface $validator,
    ) {}

    /**
     * @throws ExceptionInterface
     * @throws HttpExceptionInterface
     */
    public function __invoke(UuidInputDTO $dto): JsonResponse
    {
        $query = new GenerateDescriptionForKnownPhotographUuidQuery(
            uuid: $dto->uuid(),
        );

        $violations = $this->validator->validate($query);
        if (count($violations) > 0) {
            return JsonErrorResponse::fromViolations($violations);
        }

        $envelope = $this->bus->dispatch($query);
        $description = $envelope->last(HandledStamp::class)?->getResult();

        if (!is_string($description)) {
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, 'Something went wrong while generating the description.');
        }

        return new JsonResponse([
            'description' => $description,
        ]);
    }
}
