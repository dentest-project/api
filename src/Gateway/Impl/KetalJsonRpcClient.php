<?php

declare(strict_types=1);

namespace App\Gateway\Impl;

use App\Exception\KetalCallFailedException;
use App\Gateway\KetalGateway;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class KetalJsonRpcClient implements KetalGateway
{
    public function __construct(
        private HttpClientInterface $client,
        #[Autowire(env: 'KETAL_URL')]
        private string $ketalUrl
    ) {}

    public function pullFeatures(string $pullToken, string $inlineParameterWrapper): array
    {
        return $this->call('PullFeatures', [
            'pullToken' => $pullToken,
            'inlineParameterWrapper' => $inlineParameterWrapper,
        ]);
    }

    public function pullFolders(string $pullToken): array
    {
        return $this->call('PullFolders', [
            'pullToken' => $pullToken,
        ]);
    }

    private function call(string $method, array $params): array
    {
        try {
            $answer = $this->client->request('POST', $this->ketalUrl, [
                'json' => [
                    'jsonrpc' => '2.0',
                    'id' => 1,
                    'method' => $method,
                    'params' => $params,
                ],
            ])->toArray();
        } catch (ExceptionInterface $e) {
            throw new KetalCallFailedException($method, KetalCallFailedException::UNREACHABLE, $e->getMessage(), $e);
        }

        if (isset($answer['error'])) {
            throw new KetalCallFailedException($method, (int) $answer['error']['code'], (string) $answer['error']['message']);
        }

        return $answer['result'];
    }
}
