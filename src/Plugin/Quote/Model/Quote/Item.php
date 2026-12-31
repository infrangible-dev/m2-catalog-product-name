<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Quote\Model\Quote;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductName\Helper\Data;
use Infrangible\CatalogProductName\Model\ProductName;

/**
 * Extends the names in the cart, which orders take over.
 */
class Item
{
    /**
     * @param Data $nameHelper
     * @param ProductName $productName
     * @param Variables $variables
     */
    public function __construct(
        protected Data $nameHelper,
        protected ProductName $productName,
        protected Variables $variables
    ) {
    }

    /**
     * Replaces the name, which Magento sets from the product every time the cart is loaded.
     *
     * @param \Magento\Quote\Model\Quote\Item $subject
     * @param \Magento\Quote\Model\Quote\Item $result
     *
     * @return \Magento\Quote\Model\Quote\Item
     */
    public function afterSetProduct(
        \Magento\Quote\Model\Quote\Item $subject,
        \Magento\Quote\Model\Quote\Item $result
    ): \Magento\Quote\Model\Quote\Item {
        if ($this->nameHelper->isInCart() && $this->nameHelper->getAttributeCodes() !== []) {
            $product = $subject->getProduct();

            $subject->setData(
                'name',
                $this->productName->getText($product, $this->variables->stringValueOrDefault($product->getName()))
            );
        }

        return $result;
    }
}
