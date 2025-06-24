<?php

namespace App\Appointment\Command;



use App\DTO\AppointmentInput;

interface AppointmentCommandInterface
{
    public function execute(AppointmentInput $appointment): void;
}
