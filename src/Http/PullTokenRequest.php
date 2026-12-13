<?php

declare(strict_types=1);

namespace App\Http;

use App\Exception\KetalCallFailedException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

final class PullTokenRequest
{
    private const PREFIX = 'Pull ';

    /**
     * @param callable(string): array $pull
     */
    public static function answer(Request $request, callable $pull): Response
    {
        $authorization = (string) $request->headers->get('Authorization', '');

        if (!str_starts_with($authorization, self::PREFIX)) {
            throw new UnauthorizedHttpException('Pull');
        }

        try {
            return new JsonResponse($pull(substr($authorization, strlen(self::PREFIX))));
        } catch (KetalCallFailedException $e) {
            return match ($e->getCode()) {
                KetalCallFailedException::INVALID_PULL_TOKEN => new JsonResponse(
                    ['code' => Response::HTTP_UNAUTHORIZED, 'message' => 'Invalid Pull Token'],
                    Response::HTTP_UNAUTHORIZED
                ),
                KetalCallFailedException::USER_NOT_ALLOWED_TO_PULL_PROJECT => throw new AccessDeniedHttpException(previous: $e),
                default => throw $e,
            };
        }
    }
}
