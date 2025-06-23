<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\AppointmentCommandInterface;
use App\DTO\AppointmentInput;

readonly class DefaultHandler implements AppointmentCommandHandlerInterface
{
    public function handle(AppointmentCommandInterface $command, AppointmentInput $appointment): void
    {
        $command->execute($appointment);
    }
}
