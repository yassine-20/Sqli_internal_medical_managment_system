<?php

namespace App\Profile\Query;

interface ProfileQueryInterface
{
    public function getUserIdentifier(): ?string;
}
