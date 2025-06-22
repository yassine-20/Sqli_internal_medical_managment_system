<?php

namespace App\Appointment\Command\Interface;



use App\DTO\AppointmentInput;

interface AppointmentCommandInterface
{
    public function execute(AppointmentInput $appointment): void;
}
