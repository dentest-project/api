<?php

declare(strict_types=1);

namespace App\Gateway;

use App\Exception\KetalCallFailedException;

interface KetalGateway
{
    /**
     * @return list<array{id: string, displayPath: string, path: string, feature: string}>
     *
     * @throws KetalCallFailedException
     */
    public function pullFeatures(string $pullToken, string $inlineParameterWrapper): array;

    /**
     * @return list<array{path: string}>
     *
     * @throws KetalCallFailedException
     */
    public function pullFolders(string $pullToken): array;
}
