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

class UserRestrictionsResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * All currently imposed seller-visible restrictions resulting from sanctions. Each code occurs once, regardless of how many sanctions impose it. Empty when no qualifying restrictions apply; never null. No pagination is applied.
     *
     * @var list<UserRestrictionResponse>|null
     */
    protected $restrictions;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * All currently imposed seller-visible restrictions resulting from sanctions. Each code occurs once, regardless of how many sanctions impose it. Empty when no qualifying restrictions apply; never null. No pagination is applied.
     *
     * @return list<UserRestrictionResponse>|null
     */
    public function getRestrictions(): ?array
    {
        return $this->restrictions;
    }

    /**
     * All currently imposed seller-visible restrictions resulting from sanctions. Each code occurs once, regardless of how many sanctions impose it. Empty when no qualifying restrictions apply; never null. No pagination is applied.
     *
     * @param list<UserRestrictionResponse>|null $restrictions
     */
    public function setRestrictions(?array $restrictions): self
    {
        $this->initialized['restrictions'] = true;
        $this->restrictions = $restrictions;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['restrictions' => ['restrictions', 'getRestrictions', 'setRestrictions']];
    }
}
