<?php

namespace App\User\Query;

use App\DTO\Doctor;

interface GetAllDoctorsQueryInterface
{
    /**
     * @return Doctor[]
     */
    public function get(): array;
}
