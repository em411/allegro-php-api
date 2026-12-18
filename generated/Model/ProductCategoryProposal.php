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

class ProductCategoryProposal implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Current product category identifier.
     *
     * @var string|null
     */
    protected $current;
    /**
     * Proposed product category identifier.
     *
     * @var string|null
     */
    protected $proposal;
    /**
     * Verification message.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * Verification resolution type.
     *
     * @var string|null
     */
    protected $resolutionType;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Current product category identifier.
     */
    public function getCurrent(): ?string
    {
        return $this->current;
    }

    /**
     * Current product category identifier.
     */
    public function setCurrent(?string $current): self
    {
        $this->initialized['current'] = true;
        $this->current = $current;

        return $this;
    }

    /**
     * Proposed product category identifier.
     */
    public function getProposal(): ?string
    {
        return $this->proposal;
    }

    /**
     * Proposed product category identifier.
     */
    public function setProposal(?string $proposal): self
    {
        $this->initialized['proposal'] = true;
        $this->proposal = $proposal;

        return $this;
    }

    /**
     * Verification message.
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }

    /**
     * Verification message.
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;

        return $this;
    }

    /**
     * Verification resolution type.
     */
    public function getResolutionType(): ?string
    {
        return $this->resolutionType;
    }

    /**
     * Verification resolution type.
     */
    public function setResolutionType(?string $resolutionType): self
    {
        $this->initialized['resolutionType'] = true;
        $this->resolutionType = $resolutionType;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['current' => ['current', 'getCurrent', 'setCurrent'], 'proposal' => ['proposal', 'getProposal', 'setProposal'], 'reason' => ['reason', 'getReason', 'setReason'], 'resolutionType' => ['resolutionType', 'getResolutionType', 'setResolutionType']];
    }
}
