<?php

declare(strict_types=1);

namespace App\Domain\Attachment\Factory;

use App\DTO\AppointmentWithAttachment;
use App\Entity\AppointmentAttachment;

class DefaultAppointmentAttachmentFactory extends AbstractAppointmentAttachmentFactory
{
    public function createAttachment(AppointmentWithAttachment $input): AppointmentAttachment
    {
        $attachment = new AppointmentAttachment();
        $attachment->setLabel($input->title);
        $attachment->setFilename($input->file);
        $attachment->setOriginalName($input->orignalName);

        return $attachment;
    }
}
