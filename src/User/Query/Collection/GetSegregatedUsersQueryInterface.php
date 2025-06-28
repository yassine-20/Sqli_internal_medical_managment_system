<?php

declare(strict_types=1);

namespace App\User\Query\Collection;

interface GetSegregatedUsersQueryInterface
{
    public function getGroupName(): string;
}
