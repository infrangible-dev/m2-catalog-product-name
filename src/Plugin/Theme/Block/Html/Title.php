<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Theme\Block\Html;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductName\Model\ProductName;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product;
use Magento\Framework\Escaper;

/**
 * Extends the name in the heading of the product page.
 */
class Title
{
    /**
     * @param Registry $registryHelper
     * @param ProductName $productName
     * @param Escaper $escaper
     * @param Variables $variables
     */
    public function __construct(
        protected Registry $registryHelper,
        protected ProductName $productName,
        protected Escaper $escaper,
        protected Variables $variables
    ) {
    }

    /**
     * Adds the texts before and after the name. The page title for search engines stays the same.
     *
     * @param \Magento\Theme\Block\Html\Title $subject
     * @param string $result
     *
     * @return string
     */
    public function afterToHtml(\Magento\Theme\Block\Html\Title $subject, string $result): string
    {
        $product = $this->registryHelper->registry('current_product');

        if (! $product instanceof Product) {
            return $result;
        }

        $name = $this->variables->stringValueOrDefault($product->getName());

        // other pages of the product have their own heading
        if ($name === '' || $this->variables->stringValueOrDefault($subject->getPageHeading()) !== $name) {
            return $result;
        }

        $nameHtml = $this->variables->stringValueOrDefault($this->escaper->escapeHtml($name));

        // only as the complete content of an element, not in an attribute
        $pattern = sprintf('/>(\s*)%s(\s*)</u', preg_quote($nameHtml, '/'));

        return preg_replace_callback(
            $pattern,
            fn (array $matches): string => sprintf(
                '>%s%s%s<',
                $matches[ 1 ],
                $this->productName->getHtml($product, $nameHtml),
                $matches[ 2 ]
            ),
            $result,
            1
        ) ?? $result;
    }
}
