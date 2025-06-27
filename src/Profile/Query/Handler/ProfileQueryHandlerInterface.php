<?php

namespace App\Profile\Query\Handler;

use App\Profile\Query\ProfileQueryInterface;

interface ProfileQueryHandlerInterface
{
    public function handle(ProfileQueryInterface $query): mixed;
}
