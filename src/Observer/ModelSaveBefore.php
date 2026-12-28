<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Observer;

use Infrangible\CatalogProductOptionBadge\Model\Badge;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Prepares the badge of an option or option value before it is saved.
 */
class ModelSaveBefore implements ObserverInterface
{
    /**
     * @param Badge $badge
     */
    public function __construct(protected Badge $badge)
    {
    }

    /**
     * Prepares the badge of an option or option value before it is saved.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $object = $observer->getData('object');

        if ($object instanceof Option || $object instanceof Value) {
            $this->badge->beforeSave($object);
        }
    }
}
