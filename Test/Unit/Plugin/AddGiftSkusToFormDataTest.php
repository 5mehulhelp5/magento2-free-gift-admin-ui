<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Test\Unit\Plugin;

use Hryvinskyi\FreeGiftAdminUi\Plugin\AddGiftSkusToFormData;
use Hryvinskyi\FreeGiftApi\Api\GiftRuleSkusInterface;
use Magento\SalesRule\Model\Rule\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Text an admin typed into the gift SKUs field and that came back after a failed save is shown as typed, never
 * replaced by the stored list; the entry of a rule that has no id yet is left as it is.
 */
class AddGiftSkusToFormDataTest extends TestCase
{
    /**
     * @return void
     */
    public function testTextTheAdminTypedStaysWhileAStoredRuleGetsItsStoredSkus(): void
    {
        $plugin = new AddGiftSkusToFormData($this->skusOfRule([7 => ['9830']]));
        $typed = [GiftRuleSkusInterface::RULE_DATA_KEY => 'typed, not saved'];

        $result = $plugin->afterGetData(
            $this->createMock(DataProvider::class),
            [
                '7' => ['name' => 'Stored rule'],
                '8' => $typed,
                '' => ['name' => 'New rule'],
            ]
        );

        self::assertSame(
            [
                '7' => ['name' => 'Stored rule', GiftRuleSkusInterface::RULE_DATA_KEY => '9830'],
                '8' => $typed,
                '' => ['name' => 'New rule'],
            ],
            $result
        );
    }

    /**
     * Get a gift SKUs service that knows the SKUs of the given rules, by rule id
     *
     * @param array<int, list<string>> $skusByRuleId SKUs of each known rule
     * @return GiftRuleSkusInterface
     */
    private function skusOfRule(array $skusByRuleId): GiftRuleSkusInterface
    {
        return new class ($skusByRuleId) implements GiftRuleSkusInterface {
            /**
             * @param array<int, list<string>> $skusByRuleId SKUs of each known rule
             */
            public function __construct(private readonly array $skusByRuleId)
            {
            }

            /**
             * @inheritDoc
             */
            public function skusOf(int $ruleId): array
            {
                return $this->skusByRuleId[$ruleId] ?? [];
            }

            /**
             * @inheritDoc
             */
            public function skusOfRules(array $ruleIds): array
            {
                $skus = [];
                foreach ($ruleIds as $ruleId) {
                    $skus[$ruleId] = $this->skusOf($ruleId);
                }

                return $skus;
            }

            /**
             * @inheritDoc
             */
            public function replace(int $ruleId, array $skus): void
            {
            }
        };
    }
}
