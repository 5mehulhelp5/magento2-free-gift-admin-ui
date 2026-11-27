<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Test\Integration;

use Magento\Config\Model\Config;
use Magento\Framework\Exception\LocalizedException;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * The Link URL of the free gift goal, saved through the configuration section as the admin saves it, takes only a
 * link the cart progress bar prints; any other value is refused with a message that names the field
 */
#[AppArea('adminhtml'), AppIsolation(true), DbIsolation(true)]
class LinkUrlSettingTest extends TestCase
{
    /**
     * @return void
     */
    public function testALinkTheBarWouldNotPrintIsRefusedOnSave(): void
    {
        $config = Bootstrap::getObjectManager()->create(Config::class, ['data' => [
            'section' => 'free_gift',
            'website' => null,
            'store' => null,
            'groups' => ['bar' => ['fields' => [
                'enabled' => ['value' => '1'],
                'link_url' => ['value' => 'ftp://shop.example/lamp.html'],
            ]]],
        ]]);
        self::assertInstanceOf(Config::class, $config);

        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessageMatches('#Link URL#');

        $config->save();
    }
}
