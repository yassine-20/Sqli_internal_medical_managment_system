<?php

namespace App\Profile\Query;

class GetUserProfileQuery implements ProfileQueryInterface
{
    public function __construct(private string $identifier)
    {
    }

    public function getUserIdentifier(): ?string
    {
        return $this->identifier;
    }
}
