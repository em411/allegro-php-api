<?php

declare(strict_types=1);

/*
 * This file is part of em411's Allegro PHP API project.
 *
 * (c) em411 <contact@em411.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Em411\Allegro\Api\Model;

use Em411\Allegro\Api\Runtime\AdditionalAndPatternProperties;
use Em411\Allegro\Api\Runtime\AdditionalPropertiesInterface;

class UserSanctionsResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Sanctions affecting the authenticated seller's account and eligible for the Rules and Restrictions panel's current view, ordered by imposedAt descending. Includes sanctions with continuing effects even when revoked or cancelled. Empty when none qualify; never null. No pagination is applied.
     *
     * @var list<SanctionResponse>|null
     */
    protected $sanctions;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Sanctions affecting the authenticated seller's account and eligible for the Rules and Restrictions panel's current view, ordered by imposedAt descending. Includes sanctions with continuing effects even when revoked or cancelled. Empty when none qualify; never null. No pagination is applied.
     *
     * @return list<SanctionResponse>|null
     */
    public function getSanctions(): ?array
    {
        return $this->sanctions;
    }

    /**
     * Sanctions affecting the authenticated seller's account and eligible for the Rules and Restrictions panel's current view, ordered by imposedAt descending. Includes sanctions with continuing effects even when revoked or cancelled. Empty when none qualify; never null. No pagination is applied.
     *
     * @param list<SanctionResponse>|null $sanctions
     */
    public function setSanctions(?array $sanctions): self
    {
        $this->initialized['sanctions'] = true;
        $this->sanctions = $sanctions;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['sanctions' => ['sanctions', 'getSanctions', 'setSanctions']];
    }
}
