<?php

/**
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this module to newer
 * versions in the future.
 *
 * @category  Smile
 * @package   Smile\GiftSalesRule
 * @author    Maxime Queneau <maxime.queneau@smile.fr>
 * @copyright 2019 Smile
 * @license   Open Software License ("OSL") v. 3.0
 */

declare(strict_types=1);

namespace Smile\GiftSalesRule\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * GiftRule search results data interface.
 *
 * @api
 * @copyright 2019 Smile
 *
 * @author    Maxime Queneau <maxime.queneau@smile.fr>
 */
interface GiftRuleSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get giftrule items.
     *
     * @return \Smile\GiftSalesRule\Api\Data\GiftRuleInterface[]
     */
    public function getItems();

    /**
     * Set giftrule items.
     *
     * @param \Smile\GiftSalesRule\Api\Data\GiftRuleInterface[] $items Gift rules
     * @return $this
     */
    public function setItems(array $items);
}
