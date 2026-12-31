<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Framework\View\Element;

use Infrangible\CatalogProductName\Model\ProductName;
use Magento\Catalog\Block\Product\ProductList\Related;
use Magento\Catalog\Block\Product\ProductList\Upsell;
use Magento\Catalog\Model\Product;
use Magento\Checkout\Block\Cart\Crosssell;
use Magento\Framework\Escaper;
use Magento\Framework\View\Element\Template;

/**
 * Extends the names in the lists whose templates do not use the helper of the catalog: related products, up-sells,
 * cross-sells and widgets.
 */
class ProductList
{
    /**
     * @param ProductName $productName
     * @param Escaper $escaper
     */
    public function __construct(protected ProductName $productName, protected Escaper $escaper)
    {
    }

    /**
     * Replaces the names in the links of the products.
     *
     * The HTML of the template is changed instead of the one of the block, because widgets are cached without products.
     *
     * @param Template $subject
     * @param string $result
     *
     * @return string
     */
    public function afterFetchView(Template $subject, string $result): string
    {
        $position = 0;

        foreach ($this->getProducts($subject) as $product) {
            if ($product instanceof Product) {
                $result = $this->replaceName($result, $product, $position);
            }
        }

        return $result;
    }

    /**
     * Replaces the name in the next link that contains only the name of the product.
     *
     * @param string $html
     * @param Product $product
     * @param int $position end of the previous product, the next one follows after it
     *
     * @return string
     */
    private function replaceName(string $html, Product $product, int &$position): string
    {
        $nameHtml = $this->escaper->escapeHtml((string)$product->getName());

        if (! is_string($nameHtml) || $nameHtml === '') {
            return $html;
        }

        $pattern = sprintf('/<a\b[^>]*>\s*\K%s(?=\s*<\/a>)/u', preg_quote($nameHtml, '/'));

        if (preg_match($pattern, $html, $matches, PREG_OFFSET_CAPTURE, $position) !== 1) {
            return $html;
        }

        $extendedHtml = $this->productName->getHtml($product, $nameHtml);
        $start = $matches[ 0 ][ 1 ];
        $position = $start + strlen($extendedHtml);

        return substr_replace($html, $extendedHtml, $start, strlen($nameHtml));
    }

    /**
     * Returns the products of the block, in the order of the list.
     *
     * @param Template $block
     *
     * @return iterable
     * @phpstan-return iterable<int|string, mixed>
     */
    private function getProducts(Template $block): iterable
    {
        $products = $block instanceof Related || $block instanceof Upsell || $block instanceof Crosssell ?
            $block->getItems() : $block->getData('product_collection');

        return is_iterable($products) ? $products : [];
    }
}
