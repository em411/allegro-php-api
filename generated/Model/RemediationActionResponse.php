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

class RemediationActionResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Language-independent code of a seller remediation action. CONTACT_FORM directs the seller to contact Allegro; SETTLE_DEBT directs the seller to pay outstanding fees. SALES_QUALITY_PANEL directs the seller to the Sales Quality panel. The catalog is extensible; accept unknown codes. A code is not an API operation to impose, revoke, or appeal a sanction.
     *
     * @var string|null
     */
    protected $code;
    /**
     * Seller-facing URL where the action can be performed or further information obtained. May depend on the requested language. Actions without an available URL are omitted.
     *
     * @var string|null
     */
    protected $url;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Language-independent code of a seller remediation action. CONTACT_FORM directs the seller to contact Allegro; SETTLE_DEBT directs the seller to pay outstanding fees. SALES_QUALITY_PANEL directs the seller to the Sales Quality panel. The catalog is extensible; accept unknown codes. A code is not an API operation to impose, revoke, or appeal a sanction.
     */
    public function getCode(): ?string
    {
        return $this->code;
    }

    /**
     * Language-independent code of a seller remediation action. CONTACT_FORM directs the seller to contact Allegro; SETTLE_DEBT directs the seller to pay outstanding fees. SALES_QUALITY_PANEL directs the seller to the Sales Quality panel. The catalog is extensible; accept unknown codes. A code is not an API operation to impose, revoke, or appeal a sanction.
     */
    public function setCode(?string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;

        return $this;
    }

    /**
     * Seller-facing URL where the action can be performed or further information obtained. May depend on the requested language. Actions without an available URL are omitted.
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * Seller-facing URL where the action can be performed or further information obtained. May depend on the requested language. Actions without an available URL are omitted.
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['code' => ['code', 'getCode', 'setCode'], 'url' => ['url', 'getUrl', 'setUrl']];
    }
}
