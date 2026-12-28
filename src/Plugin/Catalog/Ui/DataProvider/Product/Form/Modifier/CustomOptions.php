<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Infrangible\CatalogProductOptionBadge\Model\Badge;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use Magento\Framework\Phrase;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Field;

/**
 * Adds the fields for the badges to the options and their values in the product form.
 */
class CustomOptions
{
    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds both fields.
     *
     * @param CustomOptionsModifier $subject
     * @param array $meta
     *
     * @phpstan-param array<int|string, mixed> $meta
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(CustomOptionsModifier $subject, array $meta): array
    {
        $optionPath = [
            CustomOptionsModifier::GROUP_CUSTOM_OPTIONS_NAME,
            'children',
            CustomOptionsModifier::GRID_OPTIONS_NAME,
            'children',
            'record',
            'children',
            CustomOptionsModifier::CONTAINER_OPTION,
            'children'
        ];

        return $this->arrays->addDeepValue(
            $this->arrays->addDeepValue(
                $meta,
                [...$optionPath, CustomOptionsModifier::CONTAINER_COMMON_NAME, 'children', Badge::FIELD_NAME],
                $this->getBadgeFieldConfig(90, __('Shown if no selected value has a badge.'))
            ),
            [
                ...$optionPath,
                CustomOptionsModifier::GRID_TYPE_SELECT_NAME,
                'children',
                'record',
                'children',
                Badge::FIELD_NAME
            ],
            $this->getBadgeFieldConfig(110)
        );
    }

    /**
     * Returns the configuration of the upload field.
     *
     * @param int $sortOrder
     * @param Phrase|null $notice
     *
     * @return array<string, mixed>
     */
    protected function getBadgeFieldConfig(int $sortOrder, ?Phrase $notice = null): array
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label'             => __('Badge'),
                        'notice'            => $notice,
                        'componentType'     => Field::NAME,
                        'dataScope'         => Badge::FIELD_NAME,
                        'dataType'          => Text::NAME,
                        'sortOrder'         => $sortOrder,
                        'formElement'       => 'imageUploader',
                        'elementTmpl'       => 'ui/form/element/uploader/image',
                        'previewTmpl'       => 'Magento_Catalog/image-preview',
                        'allowedExtensions' => 'jpg jpeg png gif',
                        'uploaderConfig'    => [
                            'url' => 'product_option_badge/image/upload'
                        ],
                        'additionalClasses' => 'catalog-product-option-badge'
                    ]
                ]
            ]
        ];
    }
}
