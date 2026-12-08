<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use rOpenDev\Google\SearchViaCurl;

final class SearchTest extends TestCase
{
    /** @dataProvider resultPages */
    public function testExtractResults(bool $mobile, string $response): void
    {
        $search = $this->getMockBuilder(SearchViaCurl::class)
            ->setConstructorArgs(['piedweb.com'])
            ->onlyMethods(['requestGoogle'])
            ->getMock();
        $search->expects($this->once())
            ->method('requestGoogle')
            ->with('https://www.google.fr/search?q=piedweb.com')
            ->willReturn($response);
        $search->setTld('fr')->setLanguage('fr')->setMobile($mobile);

        self::assertSame([
            ['type' => 'organic', 'title' => 'Pied & Web', 'link' => 'https://piedweb.com/'],
        ], $search->extractResults());
    }

    public function resultPages(): array
    {
        return [
            'desktop' => [false, '<div class="rc"><a href="https://piedweb.com/"><h3>Pied &amp; Web</h3></a></div>'],
            'mobile' => [true, '<div class="xpd"><a href="/url?q=https://piedweb.com/&amp;sa=U">'
                .'<div role="heading">Pied &amp; Web</div></a></div>'],
        ];
    }
}
