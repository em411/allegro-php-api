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

namespace Em411\Allegro\Api\Normalizer;

use Em411\Allegro\Api\Runtime\Normalizer\CheckArray;
use Em411\Allegro\Api\Runtime\Normalizer\ValidatorTrait;
use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class SanctionResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \Em411\Allegro\Api\Model\SanctionResponse::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \Em411\Allegro\Api\Model\SanctionResponse::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Em411\Allegro\Api\Model\SanctionResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('wasImposedAutomatically', $data) && \is_int($data['wasImposedAutomatically'])) {
            $data['wasImposedAutomatically'] = (bool) $data['wasImposedAutomatically'];
        }
        if (\array_key_exists('id', $data) && null !== $data['id']) {
            $object->setId($data['id']);
            unset($data['id']);
        } elseif (\array_key_exists('id', $data) && null === $data['id']) {
            $object->setId(null);
            unset($data['id']);
        }
        if (\array_key_exists('type', $data) && null !== $data['type']) {
            $object->setType($data['type']);
            unset($data['type']);
        } elseif (\array_key_exists('type', $data) && null === $data['type']) {
            $object->setType(null);
            unset($data['type']);
        }
        if (\array_key_exists('status', $data) && null !== $data['status']) {
            $object->setStatus($data['status']);
            unset($data['status']);
        } elseif (\array_key_exists('status', $data) && null === $data['status']) {
            $object->setStatus(null);
            unset($data['status']);
        }
        if (\array_key_exists('imposedAt', $data) && null !== $data['imposedAt']) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['imposedAt']);
            if (false === $date) {
                if (\is_string($data['imposedAt']) && 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['imposedAt'])) {
                    try {
                        $date = new \DateTime($data['imposedAt']);
                    } catch (\Exception) {
                        throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['imposedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['imposedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->setImposedAt($date);
            unset($data['imposedAt']);
        } elseif (\array_key_exists('imposedAt', $data) && null === $data['imposedAt']) {
            $object->setImposedAt(null);
            unset($data['imposedAt']);
        }
        if (\array_key_exists('endsAt', $data) && null !== $data['endsAt']) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['endsAt']);
            if (false === $date_1) {
                if (\is_string($data['endsAt']) && 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['endsAt'])) {
                    try {
                        $date_1 = new \DateTime($data['endsAt']);
                    } catch (\Exception) {
                        throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['endsAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['endsAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->setEndsAt($date_1);
            unset($data['endsAt']);
        } elseif (\array_key_exists('endsAt', $data) && null === $data['endsAt']) {
            $object->setEndsAt(null);
            unset($data['endsAt']);
        }
        if (\array_key_exists('reason', $data) && null !== $data['reason']) {
            $object->setReason($this->denormalizer->denormalize($data['reason'], \Em411\Allegro\Api\Model\SanctionReasonResponse::class, 'json', $context));
            unset($data['reason']);
        } elseif (\array_key_exists('reason', $data) && null === $data['reason']) {
            $object->setReason(null);
            unset($data['reason']);
        }
        if (\array_key_exists('impact', $data) && null !== $data['impact']) {
            $object->setImpact($this->denormalizer->denormalize($data['impact'], \Em411\Allegro\Api\Model\SanctionResponseImpact::class, 'json', $context));
            unset($data['impact']);
        } elseif (\array_key_exists('impact', $data) && null === $data['impact']) {
            $object->setImpact(null);
            unset($data['impact']);
        }
        if (\array_key_exists('remediationActions', $data) && null !== $data['remediationActions']) {
            $values = [];
            foreach ($data['remediationActions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Em411\Allegro\Api\Model\RemediationActionResponse::class, 'json', $context);
            }
            $object->setRemediationActions($values);
            unset($data['remediationActions']);
        } elseif (\array_key_exists('remediationActions', $data) && null === $data['remediationActions']) {
            $object->setRemediationActions(null);
            unset($data['remediationActions']);
        }
        if (\array_key_exists('wasImposedAutomatically', $data) && null !== $data['wasImposedAutomatically']) {
            $object->setWasImposedAutomatically($data['wasImposedAutomatically']);
            unset($data['wasImposedAutomatically']);
        } elseif (\array_key_exists('wasImposedAutomatically', $data) && null === $data['wasImposedAutomatically']) {
            $object->setWasImposedAutomatically(null);
            unset($data['wasImposedAutomatically']);
        }
        if (\array_key_exists('revokedAt', $data) && null !== $data['revokedAt']) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['revokedAt']);
            if (false === $date_2) {
                if (\is_string($data['revokedAt']) && 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['revokedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['revokedAt']);
                    } catch (\Exception) {
                        throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['revokedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['revokedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->setRevokedAt($date_2);
            unset($data['revokedAt']);
        } elseif (\array_key_exists('revokedAt', $data) && null === $data['revokedAt']) {
            $object->setRevokedAt(null);
            unset($data['revokedAt']);
        }
        if (\array_key_exists('cancelledAt', $data) && null !== $data['cancelledAt']) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['cancelledAt']);
            if (false === $date_3) {
                if (\is_string($data['cancelledAt']) && 1 === preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $data['cancelledAt'])) {
                    try {
                        $date_3 = new \DateTime($data['cancelledAt']);
                    } catch (\Exception) {
                        throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['cancelledAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Em411\Allegro\Api\Runtime\Normalizer\InvalidDateException($data['cancelledAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->setCancelledAt($date_3);
            unset($data['cancelledAt']);
        } elseif (\array_key_exists('cancelledAt', $data) && null === $data['cancelledAt']) {
            $object->setCancelledAt(null);
            unset($data['cancelledAt']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['type'] = $data->getType();
        $dataArray['status'] = $data->getStatus();
        $dataArray['imposedAt'] = $data->getImposedAt()->format('Y-m-d\TH:i:sP');
        $dataArray['endsAt'] = $data->getEndsAt()?->format('Y-m-d\TH:i:sP');
        $dataArray['reason'] = null === $data->getReason() ? null : new \Em411\Allegro\Api\Runtime\JsonObject($this->normalizer->normalize($data->getReason(), 'json', $context));
        $dataArray['impact'] = null === $data->getImpact() ? null : new \Em411\Allegro\Api\Runtime\JsonObject($this->normalizer->normalize($data->getImpact(), 'json', $context));
        $values = [];
        foreach ($data->getRemediationActions() as $value) {
            $values[] = null === $value ? null : new \Em411\Allegro\Api\Runtime\JsonObject($this->normalizer->normalize($value, 'json', $context));
        }
        $dataArray['remediationActions'] = $values;
        $dataArray['wasImposedAutomatically'] = $data->getWasImposedAutomatically();
        $dataArray['revokedAt'] = $data->getRevokedAt()?->format('Y-m-d\TH:i:sP');
        $dataArray['cancelledAt'] = $data->getCancelledAt()?->format('Y-m-d\TH:i:sP');
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\Em411\Allegro\Api\Model\SanctionResponse::class => false];
    }
}
