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

class GetUserRestrictions extends \Em411\Allegro\Api\Runtime\Client\BaseEndpoint implements \Em411\Allegro\Api\Runtime\Client\Endpoint
{
    use \Em411\Allegro\Api\Runtime\Client\EndpointTrait;

    /**
     * Use this resource to retrieve seller-visible restrictions currently imposed on the authenticated user's account as a result of sanctions. The complete disclosed collection is returned without pagination. If no qualifying restrictions apply, the restrictions array is empty. Each restriction contains a language-independent code, a localized description, and public references to the active blockades currently imposing it, including blockades whose reason is not disclosed in GET /sale/sanctions. Each restriction code occurs only once, even when several sanctions impose it. Revoking, cancelling, or expiring one sanction does not remove a restriction still imposed by another. A sanction retained in the Rules and Restrictions panel because of continuing effects does not by itself mean that its restrictions are still imposed. <br/><br/> New restriction codes may be introduced in the future. Accept unrecognized codes without rejecting the response and use description to display them. Do not infer operational permissions from the code or localized description. The absence of a restriction does not guarantee that an operation is available; other conditions may prevent it. This resource is not a complete account-permissions or enforcement snapshot. It does not replace GET /sale/sanctions, which provides seller-facing reasons, removal conditions, and remediation actions. <br/><br/> Separate calls to these resources can observe different moments; do not assume an atomic snapshot.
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
        return '/sale/restrictions';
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
     * @return \Em411\Allegro\Api\Model\UserRestrictionsResponse|null
     *
     * @throws \Em411\Allegro\Api\Exception\GetUserRestrictionsUnauthorizedException
     * @throws \Em411\Allegro\Api\Exception\GetUserRestrictionsForbiddenException
     * @throws \Em411\Allegro\Api\Exception\GetUserRestrictionsNotAcceptableException
     * @throws \Em411\Allegro\Api\Exception\GetUserRestrictionsTooManyRequestsException
     * @throws \Em411\Allegro\Api\Exception\GetUserRestrictionsInternalServerErrorException
     * @throws \Em411\Allegro\Api\Exception\GetUserRestrictionsServiceUnavailableException
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if ((null === $contentType) === false && (200 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            return $serializer->deserialize($body, 'Em411\Allegro\Api\Model\UserRestrictionsResponse', 'json');
        }
        if ((null === $contentType) === false && (401 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserRestrictionsUnauthorizedException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\AuthError', 'json'), $response);
        }
        if ((null === $contentType) === false && (403 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserRestrictionsForbiddenException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (406 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserRestrictionsNotAcceptableException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (429 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserRestrictionsTooManyRequestsException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (500 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserRestrictionsInternalServerErrorException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
        if ((null === $contentType) === false && (503 === $status && false !== stripos(strtolower($contentType), 'application/vnd.allegro.public.v1+json'))) {
            throw new \Em411\Allegro\Api\Exception\GetUserRestrictionsServiceUnavailableException($serializer->deserialize($body, 'Em411\Allegro\Api\Model\ErrorsHolder', 'json'), $response);
        }
    }
}
