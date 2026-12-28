<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Observer;

use Infrangible\CatalogProductOptionBadge\Model\Badge;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection as OptionCollection;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value\Collection as ValueCollection;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Prepares the badges of loaded options and option values.
 */
class CoreCollectionAbstractLoadAfter implements ObserverInterface
{
    /**
     * @param Badge $badge
     */
    public function __construct(protected Badge $badge)
    {
    }

    /**
     * Prepares the badges of loaded options and option values.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $collection = $observer->getData('collection');

        if ($collection instanceof OptionCollection || $collection instanceof ValueCollection) {
            /** @var DataObject $object */
            foreach ($collection as $object) {
                $this->badge->afterLoad($object);
            }
        }
    }
}
