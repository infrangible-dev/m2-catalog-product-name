<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Checkout\Block\Cart\Item;

use Infrangible\CatalogProductName\Helper\Data;
use Magento\Quote\Model\Quote\Item\AbstractItem;

/**
 * Shows the extended names on the cart page, which uses the name of the product instead of the one of the item.
 */
class Renderer
{
    /**
     * @param Data $nameHelper
     */
    public function __construct(protected Data $nameHelper)
    {
    }

    /**
     * Returns the name of the item, unless another name was set for the block.
     *
     * @param \Magento\Checkout\Block\Cart\Item\Renderer $subject
     * @param mixed $result
     *
     * @return mixed
     */
    public function afterGetProductName(\Magento\Checkout\Block\Cart\Item\Renderer $subject, mixed $result): mixed
    {
        $item = $subject->getItem();

        if (! $this->nameHelper->isInCart() || $this->nameHelper->getAttributeCodes() === [] ||
            $subject->hasData('product_name') || ! $item instanceof AbstractItem) {

            return $result;
        }

        return $item->getData('name') ?? $result;
    }
}
