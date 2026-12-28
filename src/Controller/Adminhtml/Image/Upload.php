<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Controller\Adminhtml\Image;

use Infrangible\Core\Controller\Adminhtml\ImageUpload;

/**
 * Uploads the badge of an option or an option value.
 */
class Upload extends ImageUpload
{
    public const ADMIN_RESOURCE = 'Magento_Catalog::products';

    /**
     * Returns the directory of the images in the media directory.
     *
     * @return string
     */
    protected function getDirectory(): string
    {
        return 'wysiwyg/custom_options';
    }
}
