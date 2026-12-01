<?php

namespace Interceptors;

use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use QuickBooksOnline\API\Interceptors\ConsoleLoggerInterceptor;

class ConsoleLoggerInterceptorTest extends TestCase
{
    public function testAlertWritesToTheConsoleAndLogFile(): void
    {
        $logFile = tempnam(sys_get_temp_dir(), 'quickbooks-log-');
        self::assertIsString($logFile);

        try {
            $logger = new ConsoleLoggerInterceptor($logFile);
            self::assertInstanceOf(LoggerInterface::class, $logger);

            $this->expectOutputRegex('/\t\[ALERT\]\t\{"source":"test"\}\tHeads up\n\n$/');
            $logger->alert('Heads up', ['source' => 'test']);

            self::assertStringEndsWith("\t[ALERT]\t{\"source\":\"test\"}\tHeads up\n", file_get_contents($logFile));
        } finally {
            unlink($logFile);
        }
    }
}
