<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Test\Unit\Plugin\Checkout\Block\Cart\Item;

use Infrangible\CatalogProductName\Helper\Data;
use Infrangible\CatalogProductName\Plugin\Checkout\Block\Cart\Item\Renderer;
use Magento\Checkout\Block\Cart\Item\Renderer as Subject;
use Magento\Quote\Model\Quote\Item;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the names on the cart page.
 */
class RendererTest extends TestCase
{
    /**
     * Settings of the module and the block with the expected name.
     *
     * @return array
     * @phpstan-return array<string, array{bool, string[], bool, string}>
     */
    public static function getCases(): array
    {
        return [
            'extended'      => [true, ['size'], false, 'Salt 1 kg'],
            'not in cart'   => [false, ['size'], false, 'Salt'],
            'no attributes' => [true, [], false, 'Salt'],
            'other name'    => [true, ['size'], true, 'Salt']
        ];
    }

    /**
     * The cart page shows the name of the item.
     *
     * @param bool $isInCart
     * @param array $attributeCodes
     * @param bool $hasOtherName
     * @param string $expected
     *
     * @phpstan-param string[] $attributeCodes
     *
     * @return void
     *
     * @dataProvider getCases
     */
    #[DataProvider('getCases')]
    public function testName(bool $isInCart, array $attributeCodes, bool $hasOtherName, string $expected): void
    {
        $helper = $this->createStub(Data::class);
        $helper->method('isInCart')->willReturn($isInCart);
        $helper->method('getAttributeCodes')->willReturn($attributeCodes);

        $item = $this->createStub(Item::class);
        $item->method('getData')->willReturn('Salt 1 kg');

        $subject = $this->createStub(Subject::class);
        $subject->method('getItem')->willReturn($item);
        $subject->method('hasData')->willReturn($hasOtherName);

        $this->assertSame($expected, (new Renderer($helper))->afterGetProductName($subject, 'Salt'));
    }
}
