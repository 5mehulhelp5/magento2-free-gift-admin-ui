<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\FreeGiftAdminUi\Model\Config\Backend;

use Hryvinskyi\CartProgressBar\Api\LinkPolicyInterface;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Value;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;

/**
 * The Link URL of the free gift goal: saved trimmed, and only when it is empty or a link the cart progress bar prints
 *
 * Which links the bar prints is the bar's link policy; a value the policy refuses is not saved, and the admin is told
 * which links are accepted.
 */
class LinkUrl extends Value
{
    /**
     * @param Context $context Model context
     * @param Registry $registry Registry the parent model requires
     * @param ScopeConfigInterface $config Reads the stored configuration
     * @param TypeListInterface $cacheTypeList Invalidates cache types after a change
     * @param LinkPolicyInterface $linkPolicy Decides which links the bar prints
     * @param AbstractResource|null $resource Resource model
     * @param AbstractDb|null $resourceCollection Resource collection
     * @param array<string, mixed> $data Initial data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        ScopeConfigInterface $config,
        TypeListInterface $cacheTypeList,
        private readonly LinkPolicyInterface $linkPolicy,
        ?AbstractResource $resource = null,
        ?AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }

    /**
     * Trim the link and refuse one the bar would not print
     *
     * @return $this
     * @throws LocalizedException When the link is neither empty nor accepted by the bar's link policy
     */
    public function beforeSave()
    {
        $link = trim((string)$this->getValue());
        if ($link !== '' && !$this->linkPolicy->accepts($link)) {
            throw new LocalizedException(__(
                'The Link URL must start with http:// or https://, or be a path on this store that starts with a '
                . 'single /, such as /lamp.html.'
            ));
        }
        $this->setValue($link);

        return parent::beforeSave();
    }
}
