<?php

namespace App\Appointment\Command\Handler;

use App\Appointment\Command\CreateAppointmentAttachmentCommand;

interface CreateAppointmentAttachmentHandlerInterface
{
    public function __invoke(CreateAppointmentAttachmentCommand $command): void;
}
