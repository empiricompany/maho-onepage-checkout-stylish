<?php

/**
 * SPDX-FileCopyrightText: 2026 Empiricompany
 * SPDX-License-Identifier: OSL-3.0
 * @package MM_OnepageCheckoutStylish
 */

declare(strict_types=1);

/**
 * Registers the item renderers that add the thumbnail and the quantity badge to
 * the order review, only while the module is enabled and the option is on. The
 * edge review handle is rendered on its own, outside the one-step layout where
 * the stylesheet block runs.
 */
final class MM_OnepageCheckoutStylish_Block_Review extends Mage_Core_Block_Abstract
{
    /** @var array<string, string> */
    private const array RENDERERS = [
        'default' => 'checkout/cart_item_renderer',
        'grouped' => 'checkout/cart_item_renderer_grouped',
        'configurable' => 'checkout/cart_item_renderer_configurable',
    ];

    #[\Override]
    protected function _prepareLayout(): static
    {
        /** @var MM_OnepageCheckoutStylish_Helper_Data $helper */
        $helper = Mage::helper('onepagecheckoutstylish');

        if ($helper->isEnabled() && $helper->areProductImagesShown()) {
            $root = $this->getLayout()?->getBlock('root');
            if ($root instanceof Mage_Checkout_Block_Onepage_Review_Info) {
                foreach (self::RENDERERS as $type => $block) {
                    $root->addItemRender(
                        $type,
                        $block,
                        'onepagecheckoutstylish/checkout/onepage/review/item.phtml',
                    );
                }
            }
        }

        return parent::_prepareLayout();
    }

    #[\Override]
    protected function _toHtml(): string
    {
        return '';
    }
}
