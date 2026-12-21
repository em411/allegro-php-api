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

class SanctionEnforcedActionResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Language-independent code of the completed consequence, for example STOP_OFFERS for stopping offers. This is not a restriction code. The catalog is extensible; accept unknown codes and display their descriptions.
     *
     * @var string|null
     */
    protected $code;
    /**
     * Date and time the action completed successfully, in ISO 8601 format.
     *
     * @var \DateTime|null
     */
    protected $executedAt;
    /**
     * Localized seller-facing description of the completed consequence.
     *
     * @var string|null
     */
    protected $description;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Language-independent code of the completed consequence, for example STOP_OFFERS for stopping offers. This is not a restriction code. The catalog is extensible; accept unknown codes and display their descriptions.
     */
    public function getCode(): ?string
    {
        return $this->code;
    }

    /**
     * Language-independent code of the completed consequence, for example STOP_OFFERS for stopping offers. This is not a restriction code. The catalog is extensible; accept unknown codes and display their descriptions.
     */
    public function setCode(?string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;

        return $this;
    }

    /**
     * Date and time the action completed successfully, in ISO 8601 format.
     */
    public function getExecutedAt(): ?\DateTime
    {
        return $this->executedAt;
    }

    /**
     * Date and time the action completed successfully, in ISO 8601 format.
     */
    public function setExecutedAt(?\DateTime $executedAt): self
    {
        $this->initialized['executedAt'] = true;
        $this->executedAt = $executedAt;

        return $this;
    }

    /**
     * Localized seller-facing description of the completed consequence.
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Localized seller-facing description of the completed consequence.
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['code' => ['code', 'getCode', 'setCode'], 'executedAt' => ['executedAt', 'getExecutedAt', 'setExecutedAt'], 'description' => ['description', 'getDescription', 'setDescription']];
    }
}
