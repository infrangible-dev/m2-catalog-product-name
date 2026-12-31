<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductName\Helper\Data;
use Infrangible\CatalogProductName\Model\ProductName;
use Infrangible\Core\Helper\Attribute;
use Magento\Catalog\Model\Product;
use Magento\Framework\Escaper;
use PHPUnit\Framework\TestCase;

/**
 * Tests the names of products.
 */
class ProductNameTest extends TestCase
{
    /**
     * The label of the brand is added before and the size after the name.
     *
     * @return void
     */
    public function testAdditions(): void
    {
        $productName = $this->createProductName();
        $product = $this->createProduct(['brand' => '7', 'size' => '<5 kg']);

        $this->assertSame('Brand & Co Flour <5 kg', $productName->getText($product, 'Flour'));
        $this->assertSame(
            '<span class="product-name-prefix"><strong>Brand &amp; Co</strong></span> Flour' .
            ' <span class="product-name-suffix">&lt;5 kg</span>',
            $productName->getHtml($product, 'Flour')
        );
    }

    /**
     * Without values, the name stays the same.
     *
     * @return void
     */
    public function testWithoutValues(): void
    {
        $productName = $this->createProductName();
        $product = $this->createProduct(['brand' => '99']);

        $this->assertSame('Flour', $productName->getText($product, 'Flour'));
        $this->assertSame('Flour', $productName->getHtml($product, 'Flour'));
    }

    /**
     * A formatted name only replaces the name in HTML.
     *
     * @return void
     */
    public function testFormattedName(): void
    {
        $productName = $this->createProductName();
        $product = $this->createProduct(['formatted_name' => 'Dry <em>yeast</em>', 'size' => '1 l']);

        $this->assertSame('Dry yeast 1 l', $productName->getText($product, 'Dry yeast'));
        $this->assertSame(
            'Dry <em>yeast</em> <span class="product-name-suffix">1 l</span>',
            $productName->getHtml($product, 'Dry yeast')
        );
    }

    /**
     * Creates the class with a bold brand before and a size after the name.
     *
     * @return ProductName
     */
    private function createProductName(): ProductName
    {
        $nameHelper = $this->createStub(Data::class);
        $nameHelper->method('getAttributeCode')->willReturnMap([[Data::PREFIX, 'brand'], [Data::SUFFIX, 'size']]);
        $nameHelper->method('getFormattedNameAttributeCode')->willReturn('formatted_name');
        $nameHelper->method('isBold')->willReturnMap([[Data::PREFIX, true], [Data::SUFFIX, false]]);

        $attributeHelper = $this->createStub(Attribute::class);
        $attributeHelper->method('getAttributeOptionValues')->willReturnCallback(
            static fn (string $entityType, string $attributeCode): array => $attributeCode === 'brand' ?
                [7 => 'Brand & Co'] : []
        );

        $escaper = $this->createStub(Escaper::class);
        $escaper->method('escapeHtml')->willReturnCallback(
            static fn (string $text, ?array $allowedTags = null): string => $allowedTags === null ?
                str_replace(['&', '<'], ['&amp;', '&lt;'], $text) : $text
        );

        return new ProductName($nameHelper, $attributeHelper, $escaper, new Variables());
    }

    /**
     * Creates a product.
     *
     * @param array $values
     *
     * @phpstan-param array<string, string> $values
     *
     * @return Product
     */
    private function createProduct(array $values): Product
    {
        $product = $this->createStub(Product::class);
        $product->method('getStoreId')->willReturn(1);
        $product->method('getData')->willReturnCallback(
            static fn (string $attributeCode): ?string => $values[ $attributeCode ] ?? null
        );

        return $product;
    }
}
