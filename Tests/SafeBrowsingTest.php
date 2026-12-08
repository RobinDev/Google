<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use rOpenDev\curl\CurlRequest;
use rOpenDev\Google\SafeBrowsing;

final class SafeBrowsingTest extends TestCase
{
    /** @dataProvider responses */
    public function testResult(string $status, bool $expected): void
    {
        $request = $this->createMock(CurlRequest::class);
        $request->method('execute')->willReturn('');
        $request->method('getHeader')->willReturn([$status]);
        $request->method('hasError')->willReturn(false);
        $safeBrowsing = $this->getMockBuilder(SafeBrowsing::class)
            ->onlyMethods(['createRequest'])
            ->getMock();
        $safeBrowsing->expects($this->once())
            ->method('createRequest')
            ->with('https://transparencyreport.google.com/transparencyreport/api/v3/safebrowsing/status?site=https://piedweb.com')
            ->willReturn($request);

        self::assertSame($expected, $safeBrowsing->IsOkForsafeBrowsing('https://piedweb.com'));
    }

    public function responses(): array
    {
        return [
            'successful request' => ['HTTP/2 200', true],
            'service unavailable' => ['HTTP/2 503', false],
        ];
    }
}
