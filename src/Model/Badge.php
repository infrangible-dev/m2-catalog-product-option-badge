<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Model;

use FeWeDev\Base\Arrays;
use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Magento\Framework\DataObject;

/**
 * Converts the badges of options and option values between the database and the form.
 *
 * The database contains the description of the image as JSON, and the form a list with this description. The address is
 * not saved, because it can change.
 */
class Badge
{
    public const FIELD_NAME = 'badge';

    /**
     * @param Arrays $arrays
     * @param Json $json
     * @param Variables $variables
     * @param Stores $storeHelper
     */
    public function __construct(
        protected Arrays $arrays,
        protected Json $json,
        protected Variables $variables,
        protected Stores $storeHelper
    ) {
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

        if (! is_string($badge)) {
            return;
        }

        $badge = $this->json->decode($badge);
        $path = is_array($badge) ? $this->getPath($badge) : '';

        $object->setData(
            self::FIELD_NAME,
            is_array($badge) && $path !== '' ?
                [['full_path' => $path, 'url' => $this->storeHelper->getMediaUrl() . $path] + $badge] : null
        );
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
        $badge = $object->getData(self::FIELD_NAME);

        if (is_string($badge) && $badge !== '') {
            return;
        }

        if (is_array($badge) && ! $this->arrays->isAssociative($badge)) {
            $badge = reset($badge);
        }

        $path = is_array($badge) ? $this->getPath($badge) : '';

        $object->setData(
            self::FIELD_NAME,
            is_array($badge) && $path !== '' ? $this->json->encode(
                ['full_path' => $path] + array_intersect_key($badge, array_flip(['name', 'type', 'size', 'file']))
            ) : null
        );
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

    /**
     * Returns the path of the image in the media directory.
     *
     * Images of the media gallery only have an address.
     *
     * @param array $badge
     * @phpstan-param array<int|string, mixed> $badge
     *
     * @return string
     */
    private function getPath(array $badge): string
    {
        $path = $this->variables->stringValueOrDefault($badge['full_path'] ?? '');

        if ($path === '') {
            $url = $this->variables->stringValueOrDefault($badge['url'] ?? '');
            $path = preg_match('#(?:^|/)(?:media/|(?=wysiwyg/))(.+)$#', $url, $matches) === 1 ? $matches[1] : '';
        }

        return $path;
    }
}
