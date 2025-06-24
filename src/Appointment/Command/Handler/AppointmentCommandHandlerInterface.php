<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\AppointmentCommandInterface;
use App\DTO\AppointmentInput;

interface AppointmentCommandHandlerInterface
{
    public function handle(AppointmentCommandInterface $command, AppointmentInput $appointment): void;
}
