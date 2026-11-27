<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Test\Integration;

use Hryvinskyi\FreeGiftApi\Api\GiftRuleSkusInterface;
use Hryvinskyi\FreeGiftApi\Api\GiftRuleActionInterface;
use Magento\Framework\Registry;
use Magento\SalesRule\Model\Rule;
use Magento\SalesRule\Model\Rule\DataProvider;
use Magento\SalesRule\Model\Rule\Metadata\ValueProvider;
use Magento\SalesRule\Model\RegistryConstants;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;

/**
 * The cart price rule form on the real wiring: the Apply options offer the free gift action beside the native ones,
 * and the form's data carries each rule's gift SKUs under the key a save reads them from; a rule without gifts shows
 * an empty field.
 */
#[AppArea('adminhtml'), DbIsolation(true)]
class RuleFormTest extends RuleTestCase
{
    /**
     * @return void
     */
    protected function tearDown(): void
    {
        $registry = $this->object(Registry::class, Bootstrap::getObjectManager()->get(Registry::class));
        $registry->unregister(RegistryConstants::CURRENT_SALES_RULE);
        parent::tearDown();
    }

    /**
     * @return void
     */
    public function testTheApplyOptionsOfTheFormOfferTheFreeGiftActionBesideTheNativeOnes(): void
    {
        $rule = $this->object(Rule::class, Bootstrap::getObjectManager()->create(Rule::class));
        $provider = $this->object(ValueProvider::class, Bootstrap::getObjectManager()->get(ValueProvider::class));

        $options = $this->applyOptions($provider->getMetadataValues($rule));

        self::assertSame('Free gift for every X spent', $options[GiftRuleActionInterface::CODE] ?? null);
        self::assertArrayHasKey(Rule::BY_PERCENT_ACTION, $options);
    }

    /**
     * @return void
     */
    public function testTheFormShowsTheGiftSkusOfEachRuleAsTheOrderedTextAndNothingForARuleWithoutGifts(): void
    {
        $withGifts = $this->saveRule(
            GiftRuleActionInterface::CODE,
            [GiftRuleSkusInterface::RULE_DATA_KEY => '9830, ABC']
        );
        $withoutGifts = $this->saveRule(GiftRuleActionInterface::CODE);

        $data = $this->formData();

        self::assertSame('9830, ABC', $data[$withGifts][GiftRuleSkusInterface::RULE_DATA_KEY] ?? null);
        self::assertSame('', $data[$withoutGifts][GiftRuleSkusInterface::RULE_DATA_KEY] ?? null);
    }

    /**
     * Get the data a freshly built rule form would load
     *
     * @return array<int|string, array<string, mixed>>
     */
    private function formData(): array
    {
        $objectManager = Bootstrap::getObjectManager();
        $registry = $this->object(Registry::class, $objectManager->get(Registry::class));
        $registry->unregister(RegistryConstants::CURRENT_SALES_RULE);
        $registry->register(RegistryConstants::CURRENT_SALES_RULE, $objectManager->create(Rule::class));
        $provider = $this->object(DataProvider::class, $objectManager->create(DataProvider::class, [
            'name' => 'sales_rule_form_data_source',
            'primaryFieldName' => 'rule_id',
            'requestFieldName' => 'id',
        ]));

        /** @var array<int|string, array<string, mixed>> $data */
        $data = $provider->getData();

        return $data;
    }

    /**
     * Get the labels of the Apply options of the form's metadata, by the action each stands for
     *
     * @param array<mixed> $metadata Metadata of the rule form
     * @return array<string, string>
     */
    private function applyOptions(array $metadata): array
    {
        $options = [];
        $path = ['actions', 'children', 'simple_action', 'arguments', 'data', 'config', 'options'];
        foreach ($this->digArray($metadata, $path) as $option) {
            if (!is_array($option) || !is_string($option['value'] ?? null)) {
                continue;
            }
            $label = $option['label'] ?? '';
            $options[$option['value']] = is_string($label) || $label instanceof \Stringable ? (string)$label : '';
        }

        return $options;
    }

    /**
     * Get the array at a path of nested keys, failing the test when the path is not there
     *
     * @param array<mixed> $tree Nested arrays
     * @param list<string> $path Keys to follow
     * @return array<mixed>
     */
    private function digArray(array $tree, array $path): array
    {
        $node = $tree;
        foreach ($path as $key) {
            $next = $node[$key] ?? null;
            if (!is_array($next)) {
                self::fail(sprintf('The form metadata has nothing at "%s".', implode('/', $path)));
            }
            $node = $next;
        }

        return $node;
    }
}
