<?php

namespace App\Appointment\Query\Handler;

use App\Appointment\Query\Interface\GetAllDoctorsQueryInterface;

class GetAllDoctorsHandler
{
    public function handle(GetAllDoctorsQueryInterface $query): array
    {
        return $query->get();
    }

}