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

class SanctionResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    /**
     * Stable public identifier of this sanction, also used in restrictions[].sanctions[].id in GET /sale/restrictions.
     *
     * @var string|null
     */
    protected $id;
    /**
     * Kind of sanction: INFO provides information; REBUKE is a reprimand without functionality restrictions; WARNING is a warning that may affect Sales Quality without imposing functionality restrictions; BLOCK imposes functionality restrictions and may also affect Sales Quality. Type alone does not identify which operations are restricted.
     *
     * @var string|null
     */
    protected $type;
    /**
     * Decision status, distinct from membership in the panel's current in-effect view. ACTIVE means that the sanction has not been revoked or cancelled. CANCELLED means that it was cancelled as incorrectly imposed; see cancelledAt. REVOKED means that it was lifted without invalidating the original decision, for example after removal conditions were met; see revokedAt. A revoked or cancelled sanction can remain in this response while it has continuing effects.
     *
     * @var string|null
     */
    protected $status;
    /**
     * Date and time the sanction was imposed, in ISO 8601 format.
     *
     * @var \DateTime|null
     */
    protected $imposedAt;
    /**
     * Scheduled end of the sanction's restriction period, in ISO 8601 format. Null means that no fixed end date is specified. A sanction may remain in the current view after this date if it has continuing effects. Earlier revocation or cancellation is recorded separately.
     *
     * @var \DateTime|null
     */
    protected $endsAt;
    /**
     * Localized reason approved for seller communication, consistent with Rules and Restrictions. Null when unavailable or not disclosable.
     *
     * @var SanctionReasonResponse|null
     */
    protected $reason;
    /**
     * Restrictions and completed consequences associated with this sanction. This sanction-specific information is not the aggregated current restriction state of the account.
     *
     * @var SanctionResponseImpact|null
     */
    protected $impact;
    /**
     * Available seller remediation actions, ordered by priority. Always an array; empty when no actions can be returned or the sanction has been revoked or cancelled. These actions supplement reason.removalConditions.
     *
     * @var list<RemediationActionResponse>|null
     */
    protected $remediationActions;
    /**
     * Whether the sanction was imposed automatically rather than manually. This does not disclose the triggering system, detection rules, or evidence.
     *
     * @var bool|null
     */
    protected $wasImposedAutomatically;
    /**
     * Date and time the sanction was revoked, in ISO 8601 format. Revocation ends the sanction without declaring the original decision incorrect. Null when it has not been revoked or the timestamp is unavailable.
     *
     * @var \DateTime|null
     */
    protected $revokedAt;
    /**
     * Date and time the sanction was cancelled as incorrectly imposed, in ISO 8601 format. Null when it has not been cancelled or the timestamp is unavailable.
     *
     * @var \DateTime|null
     */
    protected $cancelledAt;

    public function isInitialized($property): bool
    {
        return \array_key_exists($property, $this->initialized);
    }

    /**
     * Stable public identifier of this sanction, also used in restrictions[].sanctions[].id in GET /sale/restrictions.
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * Stable public identifier of this sanction, also used in restrictions[].sanctions[].id in GET /sale/restrictions.
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;

        return $this;
    }

    /**
     * Kind of sanction: INFO provides information; REBUKE is a reprimand without functionality restrictions; WARNING is a warning that may affect Sales Quality without imposing functionality restrictions; BLOCK imposes functionality restrictions and may also affect Sales Quality. Type alone does not identify which operations are restricted.
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * Kind of sanction: INFO provides information; REBUKE is a reprimand without functionality restrictions; WARNING is a warning that may affect Sales Quality without imposing functionality restrictions; BLOCK imposes functionality restrictions and may also affect Sales Quality. Type alone does not identify which operations are restricted.
     */
    public function setType(?string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;

        return $this;
    }

    /**
     * Decision status, distinct from membership in the panel's current in-effect view. ACTIVE means that the sanction has not been revoked or cancelled. CANCELLED means that it was cancelled as incorrectly imposed; see cancelledAt. REVOKED means that it was lifted without invalidating the original decision, for example after removal conditions were met; see revokedAt. A revoked or cancelled sanction can remain in this response while it has continuing effects.
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * Decision status, distinct from membership in the panel's current in-effect view. ACTIVE means that the sanction has not been revoked or cancelled. CANCELLED means that it was cancelled as incorrectly imposed; see cancelledAt. REVOKED means that it was lifted without invalidating the original decision, for example after removal conditions were met; see revokedAt. A revoked or cancelled sanction can remain in this response while it has continuing effects.
     */
    public function setStatus(?string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;

        return $this;
    }

    /**
     * Date and time the sanction was imposed, in ISO 8601 format.
     */
    public function getImposedAt(): ?\DateTime
    {
        return $this->imposedAt;
    }

    /**
     * Date and time the sanction was imposed, in ISO 8601 format.
     */
    public function setImposedAt(?\DateTime $imposedAt): self
    {
        $this->initialized['imposedAt'] = true;
        $this->imposedAt = $imposedAt;

        return $this;
    }

    /**
     * Scheduled end of the sanction's restriction period, in ISO 8601 format. Null means that no fixed end date is specified. A sanction may remain in the current view after this date if it has continuing effects. Earlier revocation or cancellation is recorded separately.
     */
    public function getEndsAt(): ?\DateTime
    {
        return $this->endsAt;
    }

    /**
     * Scheduled end of the sanction's restriction period, in ISO 8601 format. Null means that no fixed end date is specified. A sanction may remain in the current view after this date if it has continuing effects. Earlier revocation or cancellation is recorded separately.
     */
    public function setEndsAt(?\DateTime $endsAt): self
    {
        $this->initialized['endsAt'] = true;
        $this->endsAt = $endsAt;

        return $this;
    }

    /**
     * Localized reason approved for seller communication, consistent with Rules and Restrictions. Null when unavailable or not disclosable.
     */
    public function getReason(): ?SanctionReasonResponse
    {
        return $this->reason;
    }

    /**
     * Localized reason approved for seller communication, consistent with Rules and Restrictions. Null when unavailable or not disclosable.
     */
    public function setReason(?SanctionReasonResponse $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;

        return $this;
    }

    /**
     * Restrictions and completed consequences associated with this sanction. This sanction-specific information is not the aggregated current restriction state of the account.
     */
    public function getImpact(): ?SanctionResponseImpact
    {
        return $this->impact;
    }

    /**
     * Restrictions and completed consequences associated with this sanction. This sanction-specific information is not the aggregated current restriction state of the account.
     */
    public function setImpact(?SanctionResponseImpact $impact): self
    {
        $this->initialized['impact'] = true;
        $this->impact = $impact;

        return $this;
    }

    /**
     * Available seller remediation actions, ordered by priority. Always an array; empty when no actions can be returned or the sanction has been revoked or cancelled. These actions supplement reason.removalConditions.
     *
     * @return list<RemediationActionResponse>|null
     */
    public function getRemediationActions(): ?array
    {
        return $this->remediationActions;
    }

    /**
     * Available seller remediation actions, ordered by priority. Always an array; empty when no actions can be returned or the sanction has been revoked or cancelled. These actions supplement reason.removalConditions.
     *
     * @param list<RemediationActionResponse>|null $remediationActions
     */
    public function setRemediationActions(?array $remediationActions): self
    {
        $this->initialized['remediationActions'] = true;
        $this->remediationActions = $remediationActions;

        return $this;
    }

    /**
     * Whether the sanction was imposed automatically rather than manually. This does not disclose the triggering system, detection rules, or evidence.
     */
    public function getWasImposedAutomatically(): ?bool
    {
        return $this->wasImposedAutomatically;
    }

    /**
     * Whether the sanction was imposed automatically rather than manually. This does not disclose the triggering system, detection rules, or evidence.
     */
    public function setWasImposedAutomatically(?bool $wasImposedAutomatically): self
    {
        $this->initialized['wasImposedAutomatically'] = true;
        $this->wasImposedAutomatically = $wasImposedAutomatically;

        return $this;
    }

    /**
     * Date and time the sanction was revoked, in ISO 8601 format. Revocation ends the sanction without declaring the original decision incorrect. Null when it has not been revoked or the timestamp is unavailable.
     */
    public function getRevokedAt(): ?\DateTime
    {
        return $this->revokedAt;
    }

    /**
     * Date and time the sanction was revoked, in ISO 8601 format. Revocation ends the sanction without declaring the original decision incorrect. Null when it has not been revoked or the timestamp is unavailable.
     */
    public function setRevokedAt(?\DateTime $revokedAt): self
    {
        $this->initialized['revokedAt'] = true;
        $this->revokedAt = $revokedAt;

        return $this;
    }

    /**
     * Date and time the sanction was cancelled as incorrectly imposed, in ISO 8601 format. Null when it has not been cancelled or the timestamp is unavailable.
     */
    public function getCancelledAt(): ?\DateTime
    {
        return $this->cancelledAt;
    }

    /**
     * Date and time the sanction was cancelled as incorrectly imposed, in ISO 8601 format. Null when it has not been cancelled or the timestamp is unavailable.
     */
    public function setCancelledAt(?\DateTime $cancelledAt): self
    {
        $this->initialized['cancelledAt'] = true;
        $this->cancelledAt = $cancelledAt;

        return $this;
    }

    public function definedProperties(): array
    {
        return ['id' => ['id', 'getId', 'setId'], 'type' => ['type', 'getType', 'setType'], 'status' => ['status', 'getStatus', 'setStatus'], 'imposedAt' => ['imposedAt', 'getImposedAt', 'setImposedAt'], 'endsAt' => ['endsAt', 'getEndsAt', 'setEndsAt'], 'reason' => ['reason', 'getReason', 'setReason'], 'impact' => ['impact', 'getImpact', 'setImpact'], 'remediationActions' => ['remediationActions', 'getRemediationActions', 'setRemediationActions'], 'wasImposedAutomatically' => ['wasImposedAutomatically', 'getWasImposedAutomatically', 'setWasImposedAutomatically'], 'revokedAt' => ['revokedAt', 'getRevokedAt', 'setRevokedAt'], 'cancelledAt' => ['cancelledAt', 'getCancelledAt', 'setCancelledAt']];
    }
}
