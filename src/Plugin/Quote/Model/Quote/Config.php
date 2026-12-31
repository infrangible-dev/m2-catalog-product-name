<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Quote\Model\Quote;

use Infrangible\CatalogProductName\Helper\Data;

/**
 * Loads the attributes with the products in the cart.
 */
class Config
{
    /**
     * @param Data $nameHelper
     */
    public function __construct(protected Data $nameHelper)
    {
    }

    /**
     * Adds the used attributes.
     *
     * @param \Magento\Quote\Model\Quote\Config $subject
     * @param array $result
     *
     * @phpstan-param array<int|string, string> $result
     *
     * @return array
     * @phpstan-return array<int|string, string>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetProductAttributes(\Magento\Quote\Model\Quote\Config $subject, array $result): array
    {
        return $this->nameHelper->isInCart() ?
            array_unique([...array_values($result), ...$this->nameHelper->getAttributeCodes()]) : $result;
    }
}
