<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Test\Integration;

use Hryvinskyi\FreeGiftAdminUi\Model\Config\Source\GiftRules;
use Hryvinskyi\FreeGiftApi\Api\GiftRuleActionInterface;
use Magento\SalesRule\Model\Rule;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;

/**
 * The rules offered for the cart progress bar goal are the cart price rules whose action is the free gift action, each
 * labelled with its id and name, after an empty choice.
 */
#[AppArea('adminhtml'), DbIsolation(true)]
class GiftRulesSourceTest extends RuleTestCase
{
    /**
     * @return void
     */
    public function testOnlyRulesWithTheFreeGiftActionAreOfferedAfterAnEmptyChoice(): void
    {
        $giftRule = $this->saveRule(GiftRuleActionInterface::CODE, ['name' => 'Spend 70 and get a lamp']);
        $percentRule = $this->saveRule(Rule::BY_PERCENT_ACTION, ['name' => 'Ten percent off']);

        $source = $this->object(GiftRules::class, Bootstrap::getObjectManager()->create(GiftRules::class));
        $options = $source->toOptionArray();

        self::assertSame('', $options[0]['value'] ?? null);
        self::assertContains(
            ['value' => (string)$giftRule, 'label' => '#' . $giftRule . ' Spend 70 and get a lamp'],
            $options
        );
        self::assertNotContains(
            ['value' => (string)$percentRule, 'label' => '#' . $percentRule . ' Ten percent off'],
            $options
        );
    }
}
