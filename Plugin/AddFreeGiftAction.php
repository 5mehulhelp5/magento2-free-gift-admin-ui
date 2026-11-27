<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Plugin;

use Hryvinskyi\FreeGiftApi\Api\GiftRuleActionInterface;
use Magento\SalesRule\Model\Rule\Metadata\ValueProvider;

/**
 * Offers the free gift action among the Apply options of the cart price rule form
 */
class AddFreeGiftAction
{
    /**
     * Append the free gift action to the options of the Apply field
     *
     * @param ValueProvider $subject Metadata of the cart price rule form
     * @param array<mixed> $result Metadata the form is built from
     * @return array<mixed>
     */
    public function afterGetMetadataValues(ValueProvider $subject, array $result): array
    {
        return array_merge_recursive($result, [
            'actions' => [
                'children' => [
                    'simple_action' => [
                        'arguments' => [
                            'data' => [
                                'config' => [
                                    'options' => [
                                        [
                                            'label' => __('Free gift for every X spent'),
                                            'value' => GiftRuleActionInterface::CODE,
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
