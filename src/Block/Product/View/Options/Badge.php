<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Block\Product\View\Options;

use Infrangible\CatalogProductOptionBadge\Helper\Data;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template;

/**
 * Passes the badges of the options on to the script of the product page.
 */
class Badge extends Template
{
    /**
     * @param Template\Context $context
     * @param Registry $registryHelper
     * @param Data $helper
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Registry $registryHelper,
        protected Data $helper,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the badges as JSON.
     *
     * @return string
     */
    public function getOptionsConfig(): string
    {
        $product = $this->registryHelper->registry('current_product');

        return $this->helper->getOptionsConfig($product instanceof Product ? $product->getOptions() ?? [] : []);
    }
}
