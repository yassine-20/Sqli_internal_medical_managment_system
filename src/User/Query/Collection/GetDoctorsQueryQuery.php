<?php

declare(strict_types=1);

namespace App\User\Query\Collection;

class GetDoctorsQueryQuery implements GetSegregatedUsersQueryInterface
{
    public function getGroupName(): string
    {
        return 'DOCTOR';
    }
}
