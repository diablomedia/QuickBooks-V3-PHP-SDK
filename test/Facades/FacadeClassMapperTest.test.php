<?php

namespace Facades;

use PHPUnit\Framework\TestCase;
use QuickBooksOnline\API\Facades\FacadeClassMapper;

class FacadeClassMapperTest extends TestCase
{
    public function testPostingTypeMapsToPostingTypeEnum(): void
    {
        self::assertSame('PostingTypeEnum', FacadeClassMapper::EnumTypeMatch()['PostingType']);
    }
}
