<?php

namespace App\Appointment\Command;

use App\DTO\Appointment;

interface AppointmentCommandInterface
{
    public function execute(Appointment $appointment): void;
}
