<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\DeleteAppointmentAttachmentCommand;

interface DeleteAppointmentAttachmentHandlerInterface
{
    public function __invoke(DeleteAppointmentAttachmentCommand $command): void;
}
