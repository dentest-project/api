<?php

declare(strict_types=1);

namespace App\Exception;

use Exception;
use Throwable;

final class KetalCallFailedException extends Exception
{
    public const UNREACHABLE = 0;
    public const INVALID_PULL_TOKEN = 20070;
    public const USER_NOT_ALLOWED_TO_PULL_PROJECT = 20021;

    public function __construct(string $method, int $code, string $reason, ?Throwable $previous = null)
    {
        parent::__construct(sprintf('Ketal failed to answer %s: %s', $method, $reason), $code, $previous);
    }
}
