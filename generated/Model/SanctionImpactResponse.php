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

class SanctionImpactResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Seller-visible restrictions associated with this sanction, not the aggregated current account state. They can still be described for a revoked or cancelled sanction retained because of continuing effects. Use GET /sale/restrictions for currently imposed restrictions. Empty when none are disclosed; never null.
     *
     * @var list<SanctionRestrictionResponse>|null
     */
    protected $restrictions;
    /**
     * Seller-visible one-time consequences successfully completed when the sanction was imposed. Pending, in-progress, failed, and undisclosed actions are not returned. A completed action is not an ongoing restriction and is not necessarily undone when a sanction is revoked. Empty when none qualify; never null.
     *
     * @var list<SanctionEnforcedActionResponse>|null
     */
    protected $enforcedActions;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Seller-visible restrictions associated with this sanction, not the aggregated current account state. They can still be described for a revoked or cancelled sanction retained because of continuing effects. Use GET /sale/restrictions for currently imposed restrictions. Empty when none are disclosed; never null.
     *
     * @return list<SanctionRestrictionResponse>|null
     */
    public function getRestrictions(): ?array
    {
        return $this->restrictions;
    }

    /**
     * Seller-visible restrictions associated with this sanction, not the aggregated current account state. They can still be described for a revoked or cancelled sanction retained because of continuing effects. Use GET /sale/restrictions for currently imposed restrictions. Empty when none are disclosed; never null.
     *
     * @param list<SanctionRestrictionResponse>|null $restrictions
     */
    public function setRestrictions(?array $restrictions): self
    {
        $this->initialized['restrictions'] = true;
        $this->restrictions = $restrictions;

        return $this;
    }

    /**
     * Seller-visible one-time consequences successfully completed when the sanction was imposed. Pending, in-progress, failed, and undisclosed actions are not returned. A completed action is not an ongoing restriction and is not necessarily undone when a sanction is revoked. Empty when none qualify; never null.
     *
     * @return list<SanctionEnforcedActionResponse>|null
     */
    public function getEnforcedActions(): ?array
    {
        return $this->enforcedActions;
    }

    /**
     * Seller-visible one-time consequences successfully completed when the sanction was imposed. Pending, in-progress, failed, and undisclosed actions are not returned. A completed action is not an ongoing restriction and is not necessarily undone when a sanction is revoked. Empty when none qualify; never null.
     *
     * @param list<SanctionEnforcedActionResponse>|null $enforcedActions
     */
    public function setEnforcedActions(?array $enforcedActions): self
    {
        $this->initialized['enforcedActions'] = true;
        $this->enforcedActions = $enforcedActions;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['restrictions' => ['restrictions', 'getRestrictions', 'setRestrictions'], 'enforcedActions' => ['enforcedActions', 'getEnforcedActions', 'setEnforcedActions']];
    }
}
