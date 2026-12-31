<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Test\Unit\Plugin\Framework\View\Element;

use Infrangible\CatalogProductName\Model\ProductName;
use Infrangible\CatalogProductName\Plugin\Framework\View\Element\ProductList;
use Magento\Catalog\Model\Product;
use Magento\Framework\Escaper;
use Magento\Framework\View\Element\Template;
use PHPUnit\Framework\TestCase;

/**
 * Tests the names in lists that print them directly.
 */
class ProductListTest extends TestCase
{
    /**
     * Every product gets its own addition, also with the same name, and attributes of the links stay as they are.
     *
     * @return void
     */
    public function testNames(): void
    {
        $block = $this->createStub(Template::class);
        $block->method('getData')->willReturn(
            [$this->createProduct('1 kg'), $this->createProduct('$2 kg')]
        );

        $link = '<a title="Salt &amp; Co" href="/salt"> Salt &amp; Co </a>';

        $this->assertSame(
            '<a title="Salt &amp; Co" href="/salt"> Salt &amp; Co 1 kg </a>' .
            '<a title="Salt &amp; Co" href="/salt"> Salt &amp; Co $2 kg </a>',
            $this->createPlugin()->afterFetchView($block, $link . $link)
        );
    }

    /**
     * Blocks without products are not changed.
     *
     * @return void
     */
    public function testWithoutProducts(): void
    {
        $this->assertSame(
            '<a>Salt</a>',
            $this->createPlugin()->afterFetchView($this->createStub(Template::class), '<a>Salt</a>')
        );
    }

    /**
     * Creates the plugin.
     *
     * @return ProductList
     */
    private function createPlugin(): ProductList
    {
        $productName = $this->createStub(ProductName::class);
        $productName->method('getHtml')->willReturnCallback(
            static function (Product $product, string $nameHtml): string {
                $size = $product->getData('size');

                return $nameHtml . ' ' . (is_string($size) ? $size : '');
            }
        );

        $escaper = $this->createStub(Escaper::class);
        $escaper->method('escapeHtml')->willReturnCallback(
            static fn (string $text): string => htmlspecialchars($text)
        );

        return new ProductList($productName, $escaper);
    }

    /**
     * Creates a product.
     *
     * @param string $size
     *
     * @return Product
     */
    private function createProduct(string $size): Product
    {
        $product = $this->createStub(Product::class);
        $product->method('getName')->willReturn('Salt & Co');
        $product->method('getData')->willReturn($size);

        return $product;
    }
}
