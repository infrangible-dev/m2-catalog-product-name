<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductName\Helper;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;

/**
 * Reads the settings.
 */
class Data
{
    public const PREFIX = 'prefix';

    public const SUFFIX = 'suffix';

    private const CONFIG_PATH = 'infrangible_catalogproductname/';

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(protected Stores $storeHelper, protected Variables $variables)
    {
    }

    /**
     * Returns the code of the attribute before or after the name.
     *
     * @param string $part one of the constants
     *
     * @return string an empty string without attribute
     */
    public function getAttributeCode(string $part): string
    {
        return $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig(self::CONFIG_PATH . $part . '/attribute_code', '')
        );
    }

    /**
     * Returns the code of the attribute with the formatted name.
     *
     * @return string an empty string without attribute
     */
    public function getFormattedNameAttributeCode(): string
    {
        return $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'general/formatted_name', '')
        );
    }

    /**
     * Returns the codes of the attributes before and after the name.
     *
     * @return string[]
     */
    public function getAttributeCodes(): array
    {
        return array_values(
            array_filter(
                [$this->getAttributeCode(self::PREFIX), $this->getAttributeCode(self::SUFFIX)],
                static fn (string $attributeCode): bool => $attributeCode !== ''
            )
        );
    }

    /**
     * Tells whether the text before or after the name is bold.
     *
     * @param string $part one of the constants
     *
     * @return bool
     */
    public function isBold(string $part): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . $part . '/bold');
    }

    /**
     * Tells whether the names in the cart and in orders are extended as well.
     *
     * @return bool
     */
    public function isInCart(): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'general/cart');
    }
}
