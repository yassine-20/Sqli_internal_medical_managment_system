<?php

namespace App\Appointment\Query\Interface;

use App\DTO\Doctor;

interface GetAllDoctorsQueryInterface
{
    /**
     * @return Doctor[]
     */
    public function get(): array;
}
