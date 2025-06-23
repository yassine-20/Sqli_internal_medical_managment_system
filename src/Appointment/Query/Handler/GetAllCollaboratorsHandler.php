<?php

namespace App\Appointment\Query\Handler;

use App\Appointment\Query\GetAllCollaboratorsQueryInterface;

class GetAllCollaboratorsHandler
{
    public function handle(GetAllCollaboratorsQueryInterface $query): array
    {
        return $query->get();
    }

}