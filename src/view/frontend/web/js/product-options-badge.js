/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'priceUtils'
], function ($, priceUtils) {
    'use strict';

    /**
     * The addresses of the badges of an option and its values.
     *
     * @typedef {Object} OptionBadges
     * @property {String} [badge]
     * @property {Object.<String, String>} [values]
     */

    $.widget('mage.productOptionsBadge', {
        options: {
            config: {},
            parentSelector: '.column.main',
            galleryPlaceholderSelector: '[data-gallery-role=gallery-placeholder]',
            galleryLoadedEventName: 'gallery:loaded amasty_gallery:loaded',
            galleryIdentifier: [
                '.gallery-placeholder .fotorama__stage',
                '.gallery-placeholder #amasty-main-container'
            ],
            optionSelector: '.product-custom-option[name]',
            maxBadges: 5
        },

        /**
         * Shows the badges after each change of an option, and as soon as the gallery is loaded.
         *
         * @private
         */
        _create: function () {
            const render = this._render.bind(this);

            this.element.on('change', this.options.optionSelector, render);

            $(this.options.galleryPlaceholderSelector, this.options.parentSelector).on(
                this.options.galleryLoadedEventName,
                () => {
                    render();
                    this._observeAmastyGallery();
                }
            );

            render();
        },

        /**
         * Shows the badges again if the gallery of Amasty replaces its image.
         *
         * @private
         */
        _observeAmastyGallery: function () {
            const container = document.querySelector('#amasty-main-container');

            if (container && !this.amastyObserver) {
                this.amastyObserver = new MutationObserver((mutations) => {
                    if (mutations.some((mutation) => $(mutation.addedNodes).is('#amasty-main-image'))) {
                        this._render();
                    }
                });

                this.amastyObserver.observe(container, { childList: true, subtree: true });
            }
        },

        /**
         * Replaces the shown badges by those of the current selection.
         *
         * @private
         */
        _render: function () {
            const parent = $(this.options.parentSelector),
                badges = this._getBadges().slice(0, this.options.maxBadges);

            parent.find('.product-option-badges').remove();

            if (badges.length > 0) {
                parent.find(this.options.galleryIdentifier.join(',')).append(
                    $('<div>', { class: 'product-option-badges' }).append(
                        badges.map((url) => $('<div>', { class: 'product-option-badge' }).append(
                            $('<img>', { alt: '', class: 'product-option-badge-image', src: url })
                        ))
                    )
                );
            }
        },

        /**
         * Returns the addresses of the badges of the current selection, in the order of the options.
         *
         * @return {String[]}
         * @private
         */
        _getBadges: function () {
            const selection = new Map();

            this.element.find(this.options.optionSelector).each((index, field) => {
                const optionId = priceUtils.findOptionId(field);

                selection.set(optionId, (selection.get(optionId) || []).concat(this._getValues($(field))));
            });

            return Array.from(selection).flatMap(([optionId, values]) => this._getOptionBadges(optionId, values));
        },

        /**
         * Returns the badges of the selected values of an option, or else the badge of the option itself.
         *
         * @param {String} optionId
         * @param {String[]} values
         *
         * @return {String[]}
         * @private
         */
        _getOptionBadges: function (optionId, values) {
            const config = this._getOptionConfig(optionId),
                badges = values.map((value) => (config.values || {})[value]).filter(Boolean);

            return badges.length === 0 && values.length > 0 && config.badge ? [config.badge] : badges;
        },

        /**
         * Returns the addresses of the badges of an option.
         *
         * @param {String} optionId
         *
         * @return {OptionBadges}
         * @private
         */
        _getOptionConfig: function (optionId) {
            return this.options.config[optionId] || {};
        },

        /**
         * Returns the entered or selected values of a field.
         *
         * @param {jQuery} field
         *
         * @return {String[]}
         * @private
         */
        _getValues: function (field) {
            return field.is(':radio:not(:checked),:checkbox:not(:checked)') ? [] :
                [].concat(field.val()).filter(Boolean);
        }
    });

    return $.mage.productOptionsBadge;
});
