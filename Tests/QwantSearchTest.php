<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use rOpenDev\Qwant\QwantSearchViaCurl;

final class QwantSearchTest extends TestCase
{
    public function testExtractResults(): void
    {
        $search = $this->getMockBuilder(QwantSearchViaCurl::class)
            ->setConstructorArgs(['piedweb.com'])
            ->onlyMethods(['requestGoogle'])
            ->getMock();
        $search->expects($this->once())
            ->method('requestGoogle')
            ->with($this->stringStartsWith('https://api.qwant.com/api/search/web?count=10&q=piedweb.com&'))
            ->willReturn('{"data":{"result":{"items":[{"title":"<b>Pied Web</b>","url":"https://piedweb.com/"}]}}}');

        self::assertSame([
            ['type' => 'organic', 'title' => 'Pied Web', 'link' => 'https://piedweb.com/'],
        ], $search->extractResults());
    }
}
