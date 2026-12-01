<?php

namespace XSD2PHP;

use com\mikebevz\xsd2php\Wsdl;
use PHPUnit\Framework\TestCase;
use SoapClient;

/** @requires extension soap */
class WsdlTest extends TestCase
{
    public function testGeneratesWsdlForOperationsWithAndWithoutParameters(): void
    {
        require_once __DIR__ . '/../../src/XSD2PHP/src/com/mikebevz/xsd2php/Wsdl.php';

        $wsdl = new Wsdl(new TestSoapService());
        $wsdl->setLocation('https://example.test/soap');
        $xml = $wsdl->getWsdl();
        self::assertStringContainsString('location="https://example.test/soap"', $xml);

        $file = tmpfile();
        self::assertIsResource($file);
        try {
            fwrite($file, $xml);
            $client = new SoapClient(stream_get_meta_data($file)['uri'], ['cache_wsdl' => WSDL_CACHE_NONE]);

            self::assertContains('string EchoMessage(EchoMessage $EchoMessage)', $client->__getFunctions());
            self::assertContains('string GetMessage()', $client->__getFunctions());
        } finally {
            fclose($file);
        }
    }
}

final class TestSoapService
{
    /**
     * @param string $message
     * @return string
     */
    public function echoMessage(string $message): string
    {
        return $message;
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return 'hello';
    }
}
