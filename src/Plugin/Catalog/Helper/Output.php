<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Catalog\Helper;

use Infrangible\CatalogProductName\Model\ProductName;
use Magento\Catalog\Model\Product;

/**
 * Extends the names in product lists.
 */
class Output
{
    /**
     * @param ProductName $productName
     */
    public function __construct(protected ProductName $productName)
    {
    }

    /**
     * Adds the texts before and after the escaped name.
     *
     * @param \Magento\Catalog\Helper\Output $subject
     * @param mixed $result
     * @param mixed $product
     * @param mixed $attributeHtml
     * @param mixed $attributeName
     *
     * @return mixed
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterProductAttribute(
        \Magento\Catalog\Helper\Output $subject,
        mixed $result,
        mixed $product,
        mixed $attributeHtml,
        mixed $attributeName
    ): mixed {
        if ($attributeName !== 'name' || ! $product instanceof Product || ! is_string($result)) {
            return $result;
        }

        return $this->productName->getHtml($product, $result);
    }
}
