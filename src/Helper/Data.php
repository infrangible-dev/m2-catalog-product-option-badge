<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Helper;

use FeWeDev\Base\Json;
use Infrangible\CatalogProductOptionBadge\Model\Badge;
use Magento\Catalog\Api\Data\ProductCustomOptionInterface;
use Magento\Framework\DataObject;

/**
 * Returns the badges of product options.
 */
class Data
{
    /**
     * @param Json $json
     * @param Badge $badge
     */
    public function __construct(protected Json $json, protected Badge $badge)
    {
    }

    /**
     * Returns the badges for the script of the product page.
     *
     * @param ProductCustomOptionInterface[] $options
     *
     * @return string
     */
    public function getOptionsConfig(array $options): string
    {
        return $this->json->encode((object)$this->getOptionsConfigData($options)) ?? '{}';
    }

    /**
     * Returns the addresses of the badges by option: the one of the option, and those of its values.
     *
     * @param ProductCustomOptionInterface[] $options
     *
     * @return array<int|string, array{badge?: string, values?: array<int|string, string>}>
     */
    public function getOptionsConfigData(array $options): array
    {
        $config = [];

        foreach ($options as $option) {
            $optionConfig = array_filter([
                'badge'  => $this->getUrl($option),
                'values' => array_filter(array_map($this->getUrl(...), $option->getValues() ?? []))
            ]);

            if ($optionConfig !== []) {
                $config[$option->getOptionId()] = $optionConfig;
            }
        }

        return $config;
    }

    /**
     * Returns the address of the badge of an option or an option value.
     *
     * @param object $object
     *
     * @return string|null
     */
    private function getUrl(object $object): ?string
    {
        return $object instanceof DataObject ? $this->badge->getUrl($object) : null;
    }
}
