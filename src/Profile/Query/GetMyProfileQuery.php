<?php

namespace App\Profile\Query;

use Symfony\Bundle\SecurityBundle\Security;

class GetMyProfileQuery implements ProfileQueryInterface
{
    public function __construct(private Security $security)
    {
    }

    public function getUserIdentifier(): ?string
    {
        return $this->security
            ->getToken()
            ?->getUserIdentifier();
    }
}
