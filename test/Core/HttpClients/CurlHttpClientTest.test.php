<?php

namespace Core\HttpClients;

use PHPUnit\Framework\TestCase;
use QuickBooksOnline\API\Core\HttpClients\BaseCurl;
use QuickBooksOnline\API\Core\HttpClients\CurlHttpClient;

/** @requires extension curl */
class CurlHttpClientTest extends TestCase
{
    public function testPrepareRequestConfiguresCurlToReturnHeadersAndBody(): void
    {
        $curl = $this->createMock(BaseCurl::class);
        $curl->method('isCurlSet')->willReturn(true);
        $curl->expects(self::once())
            ->method('setupCurlOptArray')
            ->with(self::identicalTo([
                CURLOPT_URL => 'https://example.test/resource',
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => ['Accept:application/json'],
                CURLOPT_CONNECTTIMEOUT => 9,
                CURLOPT_TIMEOUT => 9,
                CURLOPT_HEADER => true,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 0,
            ]));

        (new CurlHttpClient($curl))->prepareRequest(
            'https://example.test/resource',
            'GET',
            ['Accept' => 'application/json'],
            null,
            9,
            false
        );
    }
}
