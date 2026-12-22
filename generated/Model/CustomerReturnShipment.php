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

class CustomerReturnShipment implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Carrier ID for the return delivery method. `UNKNOWN` indicates that the buyer arranged their own return shipment.
     *
     * @var string|null
     */
    protected $carrierId;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Carrier ID for the return delivery method. `UNKNOWN` indicates that the buyer arranged their own return shipment.
     */
    public function getCarrierId(): ?string
    {
        return $this->carrierId;
    }

    /**
     * Carrier ID for the return delivery method. `UNKNOWN` indicates that the buyer arranged their own return shipment.
     */
    public function setCarrierId(?string $carrierId): self
    {
        $this->initialized['carrierId'] = true;
        $this->carrierId = $carrierId;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['carrierId' => ['carrierId', 'getCarrierId', 'setCarrierId']];
    }
}
