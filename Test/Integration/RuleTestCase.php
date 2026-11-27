<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Test\Integration;

use Magento\SalesRule\Model\ResourceModel\Rule as RuleResource;
use Magento\SalesRule\Model\Rule;
use Magento\Store\Model\StoreManagerInterface;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * Saves cart price rules for the integration tests of the rule form
 */
abstract class RuleTestCase extends TestCase
{
    /**
     * Save a new cart price rule that is valid for the test store, with the given data on top
     *
     * @param string $simpleAction Action of the rule
     * @param array<string, mixed> $data Data set on the rule before it is saved
     * @return int Id of the saved rule
     */
    protected function saveRule(string $simpleAction, array $data = []): int
    {
        $objectManager = Bootstrap::getObjectManager();
        $resource = $this->object(RuleResource::class, $objectManager->get(RuleResource::class));
        $rule = $this->object(Rule::class, $objectManager->create(Rule::class));
        $websiteId = $this->object(StoreManagerInterface::class, $objectManager->get(StoreManagerInterface::class))
            ->getWebsite()
            ->getId();
        $rule->setData([
            'name' => 'Rule of ' . $simpleAction,
            'is_active' => 1,
            'website_ids' => [$websiteId],
            'customer_group_ids' => [0, 1, 2, 3],
            'coupon_type' => Rule::COUPON_TYPE_NO_COUPON,
            'simple_action' => $simpleAction,
            'discount_amount' => 1,
            'discount_step' => 70,
            'stop_rules_processing' => 0,
        ]);
        $rule->addData($data);
        $resource->save($rule);
        $savedId = $rule->getId();
        self::assertIsNumeric($savedId);

        return (int)$savedId;
    }

    /**
     * Check that an object the container gave is of the requested type
     *
     * @template T of object
     * @param class-string<T> $type Interface or class requested
     * @param mixed $object Object the container gave
     * @return T
     */
    protected function object(string $type, mixed $object): object
    {
        if (!$object instanceof $type) {
            throw new \LogicException(sprintf('The container gave an object that is not a %s.', $type));
        }

        return $object;
    }
}
