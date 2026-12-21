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

namespace Em411\Allegro\Api\Endpoint;

class GetUserSanctions extends \Em411\Allegro\Api\Runtime\Client\BaseEndpoint implements \Em411\Allegro\Api\Runtime\Client\Endpoint
{
    use \Em411\Allegro\Api\Runtime\Client\EndpointTrait;

    /**
     * Use this resource to get information about sanctions affecting your account. The complete collection is returned without pagination, sorted by imposedAt from newest to oldest. A sanction may remain in this view after revocation, cancellation, or the end of its restriction period while it has continuing effects, including effects on Sales Quality. Entries moved to the panel's archive are not returned. INFO, REBUKE, and WARNING sanctions are automatically moved to the archive after 30 days. This resource does not provide sanction history. An empty sanctions array means that no sanctions qualify for this view, not that every account operation is available. <br/><br/> A sanction and a restriction are different concepts. One sanction can impose several restrictions, and several sanctions can impose the same restriction. Sanction details describe the reasons, removal conditions, restrictions, and completed consequences disclosed to the seller. Use GET /sale/restrictions to determine which disclosed restrictions are currently imposed; restrictions associated with a retained revoked or cancelled sanction must not be interpreted as still imposed by that sanction. Removing one sanction does not lift a restriction still imposed by another sanction. Neither resource is a complete account-permissions or enforcement snapshot. <br/><br/> If a sanction is hidden in the panel by its visibility settings, this resource does not disclose its reason and returns reason set to null. For further information, visit the [Rules and Restrictions panel](https://salescenter.allegro.com/rules-and-restrictions) and sign in to the account connected to your application.
     *
     * @param array{
     *    "Accept-Language"?: string, //Expected language of seller-facing messages. English is used when the header is omitted or a translation is unavailable.
     * } $headerParameters
     */
    public function __construct(array $headerParameters = [])
    {
        $this->headerParameters = $headerParameters;
    }

    public function getMethod(): string
    {
        return 'GET';
    }

    public function getUri(): string
    {
        return '/sale/sanctions';
    }

    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [[], null];
    }

    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/vnd.allegro.public.v1+json']];
    }

    public function getAuthenticationScopes(): array
    {
        return ['bearer-token-for-user'];
    }

    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['Accept-Language']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['Accept-Language' => 'en-US']);
        $optionsResolver->addAllowedTypes('Accept-Language', ['string']);

        return $optionsResolver;
    }

    /**
     * @return \Em411\Allegro\Api\Model\UserSanctionsResponse|null
     *
     * @throws \Em411\Allegro\Api\Exception\GetUserSanctionsUnauthorizedException
     * @throws \Em411\Allegro\Api\Exception\GetUserSanctionsForbiddenException
     * @throws \Em411\Allegro\Api\Exception\GetUserSanctionsNotAcceptableException
     * @throws \Em411\Allegro\Api\Exception\GetUserSanctionsTooManyRequestsException
     * @throws \Em411\Allegro\Api\Exception\GetUserSanctionsInternalServerErrorException
     * @throws \Em411\Allegro\Api\Exception\GetUserSanctionsServiceUnavailableException
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if ((null === $contentType) === false && (200 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            return $serializer->deserialize($body, 'Em411\Allegro\Api\Model\UserSanctionsResponse', 'json');
        }
        if ((null === $contentType) === false && (401 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserSanctionsUnauthorizedException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\AuthError', 'json'), $response);
        }
        if ((null === $contentType) === false && (403 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserSanctionsForbiddenException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (406 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserSanctionsNotAcceptableException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (429 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserSanctionsTooManyRequestsException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (500 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserSanctionsInternalServerErrorException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (503 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserSanctionsServiceUnavailableException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
    }
}
