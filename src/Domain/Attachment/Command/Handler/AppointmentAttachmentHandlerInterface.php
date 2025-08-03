<?php

declare(strict_types=1);

namespace App\Domain\Attachment\Command\Handler;

use App\Domain\Attachment\Command\AttachmentCommandInterface;

interface AppointmentAttachmentHandlerInterface
{
    public function handle(AttachmentCommandInterface $command, mixed $appointmentWithAttachment): void;
}
