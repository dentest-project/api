<?php

declare(strict_types=1);

namespace App\Controller;

use App\Gateway\KetalGateway;
use App\Http\PullTokenRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pull/paths', methods: ['GET'])]
final readonly class PullPaths
{
    public function __construct(private KetalGateway $ketal) {}

    public function __invoke(Request $request): Response
    {
        return PullTokenRequest::answer($request, fn (string $pullToken): array => array_map(
            fn (array $folder): string => $folder['path'],
            $this->ketal->pullFolders($pullToken)
        ));
    }
}
