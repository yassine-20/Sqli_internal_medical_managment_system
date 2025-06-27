<?php

namespace App\User\Query\Handler;

use App\User\Query\GetAllDoctorsQueryInterface;

class GetAllDoctorsHandler
{
    public function handle(GetAllDoctorsQueryInterface $query): array
    {
        return $query->get();
    }
}
