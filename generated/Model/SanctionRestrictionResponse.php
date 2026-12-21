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

class SanctionRestrictionResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Language-independent restriction code. Examples include POST_NEW_OFFERS_RESTRICTED (listing new offers) and OFFER_EDIT_RESTRICTED (editing offers). The catalog is extensible; accept unknown codes. Do not use this field as an authorization or operation-availability check.
     *
     * @var string|null
     */
    protected $code;
    /**
     * Localized explanation of the restriction's effect for display to the seller. Do not programmatically identify restrictions by parsing this text.
     *
     * @var string|null
     */
    protected $description;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Language-independent restriction code. Examples include POST_NEW_OFFERS_RESTRICTED (listing new offers) and OFFER_EDIT_RESTRICTED (editing offers). The catalog is extensible; accept unknown codes. Do not use this field as an authorization or operation-availability check.
     */
    public function getCode(): ?string
    {
        return $this->code;
    }

    /**
     * Language-independent restriction code. Examples include POST_NEW_OFFERS_RESTRICTED (listing new offers) and OFFER_EDIT_RESTRICTED (editing offers). The catalog is extensible; accept unknown codes. Do not use this field as an authorization or operation-availability check.
     */
    public function setCode(?string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;

        return $this;
    }

    /**
     * Localized explanation of the restriction's effect for display to the seller. Do not programmatically identify restrictions by parsing this text.
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Localized explanation of the restriction's effect for display to the seller. Do not programmatically identify restrictions by parsing this text.
     */
    public function setDescription(?string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['code' => ['code', 'getCode', 'setCode'], 'description' => ['description', 'getDescription', 'setDescription']];
    }
}
