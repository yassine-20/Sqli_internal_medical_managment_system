<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\AppointmentCommandInterface;
use App\DTO\Appointment;

interface AppointmentCommandHandlerInterface
{
    public function handle(AppointmentCommandInterface $command, Appointment $appointment): void;
}
