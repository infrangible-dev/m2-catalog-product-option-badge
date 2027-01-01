# Infrangible Catalog Product Option Badge

Shows badges on the product image as soon as a customer selects a custom option, for example a symbol for gift wrapping
or a color patch.

## Features

- An image for each value of drop-downs, multiple selects, radio buttons and checkboxes.
- An image for the option itself, which is shown if no selected value has an own one. It also works with the other types
  of options, for example with text fields as soon as a text is entered.
- Up to five badges at the same time, in the order of the options.
- The badges are also shown for selected values when a product in the cart is edited.
- Supports the gallery of Magento and the gallery of Amasty.

## Configuration

Open a product in the admin and upload the images in the field "Badge" in the section "Customizable Options". The images
can have the formats JPG, PNG and GIF. There are no settings.

The images are shown as circles with a diameter of 100 pixels, on smaller screens of 80 or 60 pixels. Square images fit
best.

## Good to know

- The images are saved in the media directory `wysiwyg/custom_options`. Removing a badge does not delete the image.
- Admin users need the permission for products to upload images.

## Hyvä

For stores with a Hyvä theme, install
[Infrangible Catalog Product Option Badge Hyvä](https://www.infrangible.dev/modules/catalog-product-option-badge-hyva)
(`infrangible/m2-catalog-product-option-badge-hyva`) as well.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-badge
bin/magento module:enable Infrangible_CatalogProductOptionBadge
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Badge is licensed under the MIT License - see the LICENSE file for details.
