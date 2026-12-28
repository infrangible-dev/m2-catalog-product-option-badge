# Changelog

## 2.0.1

### Changed

- The upload and the conversion of the images are part of `infrangible/m2-core` 5.0.13. The class
  `Infrangible\CatalogProductOptionBadge\Model\ImageUploader` is replaced by `Infrangible\Core\Model\ImageUploader`.

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0 and `infrangible/m2-core` 5.0.
- The CSS classes have new names: `product-option-badges` for the new element that contains and positions all badges,
  `product-option-badge` and `product-option-badge-image`. The classes that start with `product_custom_option_overlay`
  and the IDs of the badges are removed.
- The configuration of the script contains the badge of an option in `badge`, and no longer instead of its values.
- The image uploader is the class `Infrangible\CatalogProductOptionBadge\Model\ImageUploader` instead of a virtual type.
- The unused permission "Product Option Badge" is removed.

### Fixed

- The product page was not available if an option and one of its values had a badge.
- Checkboxes and multiple selects showed badges twice, and kept one of them after the value was deselected.
- Badges of selected values were missing when a product in the cart was edited.
- The upload of the badge of an option failed.
- Badges showed the images of the old domain after the domain of the shop was changed.
- The columns were added to the wrong tables if the database has a table prefix.
- All admin users could upload images. The permission for products is required now.
- Files that are no images were kept in the media directory.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core` and the used Magento modules.

### Changed

- The badge of an option is shown if no selected value has an own one. It was not shown at all.
- The badges are in the order of the options, and use a second line if there is not enough space.
- The columns are declared in `db_schema.xml`. The badges are kept.

### Added

- Images with the extension `jpeg`.
- Translations into 24 languages and regions.
- Unit tests.
