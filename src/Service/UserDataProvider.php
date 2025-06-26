<?php

namespace App\Service;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;

class UserDataProvider implements UserDataProviderInterface
{
    public function __construct(private Security $security)
    {
    }

    public function getCurrentUser(): ?UserInterface
    {
        return $this->security->getUser();
    }

    public function getUserByIdentifier(string $identifier): mixed
    {
        return $this->security->getUser();
    }
}
