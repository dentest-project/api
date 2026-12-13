<?php

namespace App\Controller;

use App\Exception\KetalCallFailedException;
use App\Gateway\KetalGateway;
use App\Model\Request\PullFeaturesQueryModel;
use App\Security\TokenExtractor\AuthorizationHeaderTokenExtractor;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pull/features', methods: ['GET'])]
class PullFeatures extends Api
{
    public function __construct(
        private readonly AuthorizationHeaderTokenExtractor $tokenExtractor,
        private readonly KetalGateway $ketal
    ) {}

    public function __invoke(Request $request, PullFeaturesQueryModel $query): Response
    {
        try {
            $features = $this->ketal->pullFeatures(
                (string) $this->tokenExtractor->extract($request),
                $query->inlineParameterWrapper
            );
        } catch (KetalCallFailedException $e) {
            throw match ($e->getCode()) {
                KetalCallFailedException::INVALID_PULL_TOKEN => new NotFoundHttpException(previous: $e),
                KetalCallFailedException::USER_NOT_ALLOWED_TO_PULL_PROJECT => new AccessDeniedHttpException(previous: $e),
                default => $e,
            };
        }

        return new JsonResponse(array_map(
            fn (array $feature): array => $this->pulled($feature, $query->withId),
            $features
        ));
    }

    private function pulled(array $feature, bool $withId): array
    {
        $element = [
            'displayPath' => $feature['displayPath'],
            'path' => $feature['path'],
            'feature' => $feature['feature'],
        ];

        if ($withId) {
            $element['id'] = $feature['id'];
        }

        return $element;
    }
}
