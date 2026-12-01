<?php

namespace Core\HttpClients;

use PHPUnit\Framework\TestCase;
use QuickBooksOnline\API\Core\HttpClients\BaseCurl;

/** @requires extension curl */
class BaseCurlTest extends TestCase
{
    public function testCloseReleasesTheHandleAndAllowsReinitialization(): void
    {
        $curl = new BaseCurl();
        self::assertTrue($curl->isCurlSet());

        $curl->close();
        self::assertFalse($curl->isCurlSet());

        $curl->init();
        self::assertTrue($curl->isCurlSet());
    }

    public function testClosingAnAlreadyClosedHandleThrows(): void
    {
        $curl = new BaseCurl();
        $curl->close();

        $this->expectException(\TypeError::class);
        $curl->close();
    }
}
