<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductName\Helper\Data;
use Infrangible\Core\Helper\Attribute;
use Magento\Catalog\Model\Product;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\LocalizedException;

/**
 * Adds the values of attributes to the name of a product.
 */
class ProductName
{
    /** The HTML tags of a formatted name. */
    private const ALLOWED_TAGS = ['b', 'br', 'em', 'i', 'small', 'span', 'strong', 'sub', 'sup'];

    /**
     * @param Data $nameHelper
     * @param Attribute $attributeHelper
     * @param Escaper $escaper
     * @param Variables $variables
     */
    public function __construct(
        protected Data $nameHelper,
        protected Attribute $attributeHelper,
        protected Escaper $escaper,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the name with the additions as plain text.
     *
     * @param Product $product
     * @param string $name
     *
     * @return string
     */
    public function getText(Product $product, string $name): string
    {
        $parts = [$this->getAddition($product, Data::PREFIX), $name, $this->getAddition($product, Data::SUFFIX)];

        return implode(' ', array_filter($parts, static fn (string $part): bool => $part !== ''));
    }

    /**
     * Returns the name with the additions as HTML. A formatted name replaces the name.
     *
     * @param Product $product
     * @param string $nameHtml escaped name
     *
     * @return string
     */
    public function getHtml(Product $product, string $nameHtml): string
    {
        $parts = [
            $this->getAdditionHtml($product, Data::PREFIX),
            $this->getFormattedNameHtml($product) ?? $nameHtml,
            $this->getAdditionHtml($product, Data::SUFFIX)
        ];

        return implode(' ', array_filter($parts, static fn (string $part): bool => $part !== ''));
    }

    /**
     * Returns the formatted name with the allowed HTML tags.
     *
     * @param Product $product
     *
     * @return string|null null without formatted name
     */
    private function getFormattedNameHtml(Product $product): ?string
    {
        $attributeCode = $this->nameHelper->getFormattedNameAttributeCode();

        $name = $attributeCode === '' ? '' :
            trim($this->variables->stringValueOrDefault($product->getData($attributeCode)));

        return $name === '' ? null :
            $this->variables->stringValueOrDefault($this->escaper->escapeHtml($name, self::ALLOWED_TAGS));
    }

    /**
     * Returns the text before or after the name as HTML.
     *
     * @param Product $product
     * @param string $part
     *
     * @return string
     */
    private function getAdditionHtml(Product $product, string $part): string
    {
        $addition = $this->getAddition($product, $part);

        if ($addition === '') {
            return '';
        }

        $html = $this->variables->stringValueOrDefault($this->escaper->escapeHtml($addition));

        return sprintf(
            '<span class="product-name-%s">%s</span>',
            $part,
            $this->nameHelper->isBold($part) ? sprintf('<strong>%s</strong>', $html) : $html
        );
    }

    /**
     * Returns the text before or after the name, with the labels of options.
     *
     * @param Product $product
     * @param string $part
     *
     * @return string
     */
    private function getAddition(Product $product, string $part): string
    {
        $attributeCode = $this->nameHelper->getAttributeCode($part);

        $value = $attributeCode === '' ? '' :
            trim($this->variables->stringValueOrDefault($product->getData($attributeCode)));

        if ($value === '') {
            return '';
        }

        try {
            $options = $this->attributeHelper->getAttributeOptionValues(
                Product::ENTITY,
                $attributeCode,
                $this->variables->intValue($product->getStoreId())
            );
        } catch (LocalizedException) {
            // the attribute was deleted
            return '';
        }

        if ($options === []) {
            return $value;
        }

        $labels = array_map(
            fn (string $optionId): string => $this->variables->stringValueOrDefault($options[ $optionId ] ?? null),
            explode(',', $value)
        );

        return implode(', ', array_filter($labels, static fn (string $label): bool => $label !== ''));
    }
}
