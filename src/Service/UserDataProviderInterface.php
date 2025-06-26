<?php

namespace App\Service;

use Symfony\Component\Security\Core\User\UserInterface;

interface UserDataProviderInterface
{
    public function getCurrentUser(): ?UserInterface;
}
