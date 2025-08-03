<?php

namespace App\Domain\Attachment\Command\Handler;

use App\Domain\Attachment\Command\DeleteAppointmentAttachmentCommand;

interface DeleteAppointmentAttachmentHandlerInterface
{
    public function __invoke(DeleteAppointmentAttachmentCommand $command): void;
}
