<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Plugin\Catalog\Model;

use Infrangible\CatalogProductName\Helper\Data;

/**
 * Loads the attributes in product lists.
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
     * @param \Magento\Catalog\Model\Config $subject
     * @param array $result
     *
     * @phpstan-param array<int|string, string> $result
     *
     * @return array
     * @phpstan-return array<int|string, string>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetProductAttributes(\Magento\Catalog\Model\Config $subject, array $result): array
    {
        $attributeCodes = [...array_values($result), ...$this->nameHelper->getAttributeCodes()];
        $formattedNameAttributeCode = $this->nameHelper->getFormattedNameAttributeCode();

        if ($formattedNameAttributeCode !== '') {
            $attributeCodes[] = $formattedNameAttributeCode;
        }

        return array_unique($attributeCodes);
    }
}
