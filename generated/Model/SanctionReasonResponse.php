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

class SanctionReasonResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Seller-facing name of the reason.
     *
     * @var string|null
     */
    protected $name;
    /**
     * Seller-facing explanation of why the sanction was imposed.
     *
     * @var string|null
     */
    protected $description;
    /**
     * Applicable regulatory, policy, or terms-and-conditions basis approved for disclosure. Null when unavailable or not eligible for disclosure.
     *
     * @var string|null
     */
    protected $violatedTerms;
    /**
     * Seller-facing conditions and steps for lifting the sanction, disclosed according to the same rules as in Rules and Restrictions. Null when unavailable, not applicable, or not eligible for disclosure.
     *
     * @var string|null
     */
    protected $removalConditions;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Seller-facing name of the reason.
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * Seller-facing name of the reason.
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;

        return $this;
    }

    /**
     * Seller-facing explanation of why the sanction was imposed.
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Seller-facing explanation of why the sanction was imposed.
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;

        return $this;
    }

    /**
     * Applicable regulatory, policy, or terms-and-conditions basis approved for disclosure. Null when unavailable or not eligible for disclosure.
     */
    public function getViolatedTerms(): ?string
    {
        return $this->violatedTerms;
    }

    /**
     * Applicable regulatory, policy, or terms-and-conditions basis approved for disclosure. Null when unavailable or not eligible for disclosure.
     */
    public function setViolatedTerms(?string $violatedTerms): self
    {
        $this->initialized['violatedTerms'] = true;
        $this->violatedTerms = $violatedTerms;

        return $this;
    }

    /**
     * Seller-facing conditions and steps for lifting the sanction, disclosed according to the same rules as in Rules and Restrictions. Null when unavailable, not applicable, or not eligible for disclosure.
     */
    public function getRemovalConditions(): ?string
    {
        return $this->removalConditions;
    }

    /**
     * Seller-facing conditions and steps for lifting the sanction, disclosed according to the same rules as in Rules and Restrictions. Null when unavailable, not applicable, or not eligible for disclosure.
     */
    public function setRemovalConditions(?string $removalConditions): self
    {
        $this->initialized['removalConditions'] = true;
        $this->removalConditions = $removalConditions;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['name' => ['name', 'getName', 'setName'], 'description' => ['description', 'getDescription', 'setDescription'], 'violatedTerms' => ['violatedTerms', 'getViolatedTerms', 'setViolatedTerms'], 'removalConditions' => ['removalConditions', 'getRemovalConditions', 'setRemovalConditions']];
    }
}
