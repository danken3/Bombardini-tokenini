<?php

namespace App\Security;

use App\Repository\UserRepository;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

class ApiKeyHandler implements AccessTokenHandlerInterface
{
    public function __construct(private UserRepository $userRepository)
    {
    }

    public function getUserBadgeFrom(#[\SensitiveParameter] string $accessToken): UserBadge
    {
        $user = $this->userRepository->findOneBy([
            'apiKeyHash' => hash('sha256', $accessToken),
        ]);

        if ($user === null) {
            throw new BadCredentialsException('Nieprawidłowy klucz API.');
        }

        return new UserBadge($user->getUserIdentifier());
    }
}
