<?php

namespace App\Appointment\Query;

use App\DTO\Doctor;

interface GetAllDoctorsQueryInterface
{
    /**
     * @return Doctor[]
     */
    public function get(): array;
}
