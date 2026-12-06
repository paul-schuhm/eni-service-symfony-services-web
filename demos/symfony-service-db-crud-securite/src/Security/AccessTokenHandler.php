<?php

namespace App\Security;
use App\Repository\AccessTokenRepository;


use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

class AccessTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(private AccessTokenRepository $repository) {}

    public function getUserBadgeFrom(#[\SensitiveParameter] string $accessToken): UserBadge
    {
        $entity = $this->repository->findOneBy(['tokenHash' => hash('sha256', $accessToken)]);

        if (null === $entity) {
            throw new BadCredentialsException('Invalid credentials.');
        }

        return new UserBadge($entity->getUser()->getUserIdentifier());
    }
}