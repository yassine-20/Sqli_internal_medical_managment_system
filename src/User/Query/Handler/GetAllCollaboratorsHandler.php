<?php

namespace App\User\Query\Handler;

use App\User\Query\GetAllCollaboratorsQueryInterface;

class GetAllCollaboratorsHandler
{
    public function handle(GetAllCollaboratorsQueryInterface $query): array
    {
        return $query->get();
    }
}
