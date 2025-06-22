<?php

namespace App\Appointment\Query\Interface;

use App\Entity\Appointment;

interface GetAppointmentByIdQueryInterface
{
    public function get(): ?Appointment;

}