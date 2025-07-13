<?php

declare(strict_types=1);

namespace App\User\Query\Collection;

interface GetSegregatedUsersHandlerInterface
{
    public function handle(GetSegregatedUsersQueryInterface $query): array;
}
