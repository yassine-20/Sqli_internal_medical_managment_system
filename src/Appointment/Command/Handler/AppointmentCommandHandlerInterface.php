<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\AppointmentCommandInterface;
use App\DTO\Appointment as AppointmentDTO;

interface AppointmentCommandHandlerInterface
{
    public function handle(AppointmentCommandInterface $command, AppointmentDTO $appointment): void;
}
