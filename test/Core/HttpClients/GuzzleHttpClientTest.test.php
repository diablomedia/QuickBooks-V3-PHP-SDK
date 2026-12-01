<?php

namespace Core\HttpClients;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use QuickBooksOnline\API\Core\HttpClients\GuzzleHttpClient;
use QuickBooksOnline\API\Exception\SdkException;

class GuzzleHttpClientTest extends TestCase
{
    public function testReturnsTheResponseFromGuzzle(): void
    {
        $client = $this->createHttpClient(new Response(200, [
            'Content-Type' => 'application/json',
            'intuit_tid' => 'request-123',
        ], '{"result":"ok"}'));

        $response = $client->makeAPICall('https://example.test/resource', 'GET', [], null, null, false);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('request-123', $response->getIntuitTid());
        self::assertSame('{"result":"ok"}', (string) $response->getBody());
    }

    public function testWrapsAnHttpErrorFromGuzzle(): void
    {
        $client = $this->createHttpClient(new Response(400, [], 'Invalid request'));

        $this->expectException(SdkException::class);
        $this->expectExceptionMessage('Invalid request');
        $client->makeAPICall('https://example.test/resource', 'GET', [], null, null, false);
    }

    public function testWrapsARequestErrorWithoutAResponse(): void
    {
        $url = 'https://example.test/resource';
        $client = $this->createHttpClient(new RequestException('Request failed', new Request('GET', $url)));

        $this->expectException(SdkException::class);
        $this->expectExceptionMessage('Network Error:Request failed');
        $client->makeAPICall($url, 'GET', [], null, null, false);
    }

    private function createHttpClient(Response|RequestException $result): GuzzleHttpClient
    {
        return new GuzzleHttpClient(new Client(['handler' => MockHandler::createWithMiddleware([$result])]));
    }
}
