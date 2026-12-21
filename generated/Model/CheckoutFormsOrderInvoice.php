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

class CheckoutFormsOrderInvoice implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * @var string|null
     */
    protected $id;
    /**
     * @var string|null
     */
    protected $invoiceNumber;
    /**
     * @var \DateTime|null
     */
    protected $createdAt;
    /**
     * @var CheckoutFormsOrderInvoiceFile|null
     */
    protected $file;
    /**
     * Additional invoice file verification.
     *
     * @var CheckoutFormsOrderInvoiceFileVerification|null
     */
    protected $verification;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;

        return $this;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(?string $invoiceNumber): self
    {
        $this->initialized['invoiceNumber'] = true;
        $this->invoiceNumber = $invoiceNumber;

        return $this;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getFile(): ?CheckoutFormsOrderInvoiceFile
    {
        return $this->file;
    }

    public function setFile(?CheckoutFormsOrderInvoiceFile $file): self
    {
        $this->initialized['file'] = true;
        $this->file = $file;

        return $this;
    }

    /**
     * Additional invoice file verification.
     */
    public function getVerification(): ?CheckoutFormsOrderInvoiceFileVerification
    {
        return $this->verification;
    }

    /**
     * Additional invoice file verification.
     */
    public function setVerification(?CheckoutFormsOrderInvoiceFileVerification $verification): self
    {
        $this->initialized['verification'] = true;
        $this->verification = $verification;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['id' => ['id', 'getId', 'setId'], 'invoiceNumber' => ['invoiceNumber', 'getInvoiceNumber', 'setInvoiceNumber'], 'createdAt' => ['createdAt', 'getCreatedAt', 'setCreatedAt'], 'file' => ['file', 'getFile', 'setFile'], 'verification' => ['verification', 'getVerification', 'setVerification']];
    }
}
