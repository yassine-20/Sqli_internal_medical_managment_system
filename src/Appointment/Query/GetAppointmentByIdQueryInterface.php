<?php

namespace App\Appointment\Query;

use App\Entity\Appointment;

interface GetAppointmentByIdQueryInterface
{
    public function get(): ?Appointment;
}
