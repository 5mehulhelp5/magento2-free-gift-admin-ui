<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Plugin;

use Hryvinskyi\FreeGiftApi\Api\GiftRuleSkusInterface;
use Magento\SalesRule\Model\Rule\DataProvider;

/**
 * Puts the gift SKUs of each cart price rule into the data of the rule form, as one text
 *
 * The text is filled under the key a save reads the gift SKUs from, so a form posted back saves what it shows. An
 * entry that already carries the key, such as the text an admin entered before a failed save, is left as it is, and
 * so is the entry of a rule that has no id yet.
 */
class AddGiftSkusToFormData
{
    private const SEPARATOR = ', ';

    /**
     * @param GiftRuleSkusInterface $giftRuleSkus Reads the gift SKUs of the rules
     */
    public function __construct(
        private readonly GiftRuleSkusInterface $giftRuleSkus
    ) {
    }

    /**
     * Add the gift SKUs of each stored rule to its entry of the form data
     *
     * @param DataProvider $subject Data provider of the cart price rule form
     * @param array<int|string,array<string,mixed>>|null $result Form data by rule id
     * @return array<int|string,array<string,mixed>>|null
     */
    public function afterGetData(DataProvider $subject, ?array $result): ?array
    {
        if ($result === null) {
            return null;
        }

        $ruleIds = [];
        foreach ($result as $ruleId => $entry) {
            $isStoredRule = is_numeric($ruleId) && (int)$ruleId > 0;
            if ($isStoredRule && !array_key_exists(GiftRuleSkusInterface::RULE_DATA_KEY, $entry)) {
                $ruleIds[] = (int)$ruleId;
            }
        }
        if ($ruleIds === []) {
            return $result;
        }

        foreach ($this->giftRuleSkus->skusOfRules($ruleIds) as $ruleId => $skus) {
            $result[$ruleId][GiftRuleSkusInterface::RULE_DATA_KEY] = implode(self::SEPARATOR, $skus);
        }

        return $result;
    }
}
