<?php

namespace App\Appointment\Command\Handler;


use App\Appointment\Command\Interface\AppointmentCommandInterface;
use App\DTO\AppointmentInput;


readonly class AddAppointmentHandler
{
    public function execute(AppointmentCommandInterface $command, AppointmentInput $appointment): void
    {
        $command->execute($appointment);
    }
}
