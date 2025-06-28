<?php

declare(strict_types=1);

namespace App\User\Query\Collection;

class GetUsersQueryQuery implements GetSegregatedUsersQueryInterface
{
    public function getGroupName(): string
    {
        return 'USER';
    }
}
