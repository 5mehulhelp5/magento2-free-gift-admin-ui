<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Model\Config\Source;

use Hryvinskyi\FreeGiftApi\Api\GiftRuleActionInterface;
use Magento\Framework\Data\OptionSourceInterface;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory;

/**
 * The cart price rules that give gifts, as the options of a select: an empty choice, then each rule by its id and name
 */
class GiftRules implements OptionSourceInterface
{
    /**
     * @param CollectionFactory $collectionFactory Creates the collection of cart price rules
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory
    ) {
    }

    /**
     * @inheritDoc
     *
     * @return list<array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [['value' => '', 'label' => (string)__('-- Please Select --')]];

        $rules = $this->collectionFactory->create()
            ->addFieldToFilter('simple_action', GiftRuleActionInterface::CODE)
            ->setOrder('rule_id', 'ASC');
        foreach ($rules->getItems() as $rule) {
            $ruleId = $rule->getData('rule_id');
            if (!is_numeric($ruleId)) {
                continue;
            }
            $name = $rule->getData('name');
            $options[] = [
                'value' => (string)$ruleId,
                'label' => '#' . $ruleId . ' ' . (is_string($name) ? $name : ''),
            ];
        }

        return $options;
    }
}
