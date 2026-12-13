<?php

declare(strict_types=1);

namespace App\Controller;

use App\Gateway\KetalGateway;
use App\Http\PullTokenRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pull/features', methods: ['GET'])]
final readonly class PullFeatures
{
    public function __construct(private KetalGateway $ketal) {}

    public function __invoke(Request $request): Response
    {
        $inlineParameterWrapper = $request->query->getString('inlineParameterWrapper');
        $withId = $request->query->getBoolean('withId');

        return PullTokenRequest::answer($request, fn (string $pullToken): array => array_map(
            fn (array $feature): array => $this->pulled($feature, $withId),
            $this->ketal->pullFeatures($pullToken, $inlineParameterWrapper)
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
