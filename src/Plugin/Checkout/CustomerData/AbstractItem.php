<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Checkout\CustomerData;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductName\Helper\Data;
use Magento\Framework\Escaper;
use Magento\Quote\Model\Quote\Item;

/**
 * Shows the extended names in the mini cart, which uses the name of the product instead of the one of the item.
 */
class AbstractItem
{
    /**
     * @param Data $nameHelper
     * @param Escaper $escaper
     * @param Variables $variables
     */
    public function __construct(
        protected Data $nameHelper,
        protected Escaper $escaper,
        protected Variables $variables
    ) {
    }

    /**
     * Replaces the name, which is HTML.
     *
     * @param \Magento\Checkout\CustomerData\AbstractItem $subject
     * @param array $result
     * @param Item $item
     *
     * @phpstan-param array<string, mixed> $result
     *
     * @return array
     * @phpstan-return array<string, mixed>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetItemData(
        \Magento\Checkout\CustomerData\AbstractItem $subject,
        array $result,
        Item $item
    ): array {
        $name = $this->variables->stringValueOrDefault($item->getData('name'));

        if ($name !== '' && $this->nameHelper->isInCart() && $this->nameHelper->getAttributeCodes() !== []) {
            $result[ 'product_name' ] = $this->escaper->escapeHtml($name);
        }

        return $result;
    }
}
