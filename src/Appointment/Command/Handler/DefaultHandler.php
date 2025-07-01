<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\AppointmentCommandInterface;
use App\DTO\Appointment;

readonly class DefaultHandler implements AppointmentCommandHandlerInterface
{
    public function handle(AppointmentCommandInterface $command, Appointment $appointment): void
    {
        $command->execute($appointment);
    }
}
