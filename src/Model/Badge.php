<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\MediaImage;
use Magento\Framework\DataObject;

/**
 * Converts the badges of options and option values between the database and the form.
 */
class Badge
{
    public const FIELD_NAME = 'badge';

    /**
     * @param MediaImage $mediaImage
     * @param Variables $variables
     */
    public function __construct(protected MediaImage $mediaImage, protected Variables $variables)
    {
    }

    /**
     * Prepares an option or an option value that was loaded from the database.
     *
     * @param DataObject $object
     *
     * @return void
     */
    public function afterLoad(DataObject $object): void
    {
        $badge = $object->getData(self::FIELD_NAME);

        if (is_string($badge)) {
            $object->setData(self::FIELD_NAME, $this->mediaImage->decode($badge));
        }
    }

    /**
     * Prepares an option or an option value for the database. The form does not send removed images.
     *
     * @param DataObject $object
     *
     * @return void
     */
    public function beforeSave(DataObject $object): void
    {
        $badge = $this->mediaImage->encode($object->getData(self::FIELD_NAME));

        $object->setData(self::FIELD_NAME, $badge === '' ? null : $badge);
    }

    /**
     * Returns the address of the image of a loaded option or option value.
     *
     * @param DataObject $object
     *
     * @return string|null
     */
    public function getUrl(DataObject $object): ?string
    {
        $badge = $object->getData(self::FIELD_NAME);
        $badge = is_array($badge) ? reset($badge) : null;

        return is_array($badge) && isset($badge['url']) ? $this->variables->stringValue($badge['url']) : null;
    }
}
