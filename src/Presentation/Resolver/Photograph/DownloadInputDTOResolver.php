<?php

namespace App\Presentation\Resolver\Photograph;

use App\Presentation\DTO\Photograph\DownloadInputDTO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

class DownloadInputDTOResolver implements ValueResolverInterface
{
    private const string SEPARATOR = ',';

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if ($argument->getType() !== DownloadInputDTO::class) {
            return [];
        }

        yield new DownloadInputDTO(
            uuids: $this->resolveUuids($request),
        );
    }

    /**
     * Turns "?uuids=B,a, ,A" into ['b', 'a']: trimmed, lowercased, without empty values or duplicates.
     *
     * @return array<string>
     */
    private function resolveUuids(Request $request): array
    {
        $uuids = explode(self::SEPARATOR, $request->query->getString('uuids'))
            |> (fn (array $x) => array_map(trim(...), $x))
            |> (fn (array $x) => array_map(strtolower(...), $x))
            |> (fn (array $x) => array_filter($x, fn ($uuid) => $uuid !== ''))
            |> array_unique(...)
            |> array_values(...)
        ;

        return $uuids;
    }
}
