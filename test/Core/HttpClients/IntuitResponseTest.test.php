<?php

namespace Core\HttpClients;

use PHPUnit\Framework\TestCase;
use QuickBooksOnline\API\Core\HttpClients\FaultHandler;
use QuickBooksOnline\API\Core\HttpClients\IntuitResponse;

class IntuitResponseTest extends TestCase
{
    public function testFailedResponseRetainsFaultDetails(): void
    {
        $body = '<IntuitResponse><Fault type="ValidationFault"><Error code="123">'
            . '<Message>Invalid invoice</Message></Error></Fault></IntuitResponse>';
        $response = new IntuitResponse(['Content-Type' => 'application/xml', 'intuit_tid' => 'request-123'], $body, 400);
        $fault = $response->getFaultHandler();

        self::assertInstanceOf(FaultHandler::class, $fault);
        self::assertSame(400, $fault->getHttpStatusCode());
        self::assertSame($body, $fault->getResponseBody());
        self::assertSame('request-123', $fault->getIntuitTid());
        self::assertSame('ValidationFault', $fault->getIntuitErrorType());
        self::assertSame('Invalid invoice', $fault->getIntuitErrorMessage());
    }
}
