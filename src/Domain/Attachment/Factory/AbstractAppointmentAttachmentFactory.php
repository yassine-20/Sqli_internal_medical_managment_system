<?php

declare(strict_types=1);

namespace App\Domain\Attachment\Factory;

use App\DTO\AppointmentWithAttachment;
use App\Entity\Appointment as AppointmentEntity;
use App\Entity\AppointmentAttachment;
use Doctrine\ORM\EntityManagerInterface;

abstract class AbstractAppointmentAttachmentFactory
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    abstract public function createAttachment(AppointmentWithAttachment $input): AppointmentAttachment;

    public function saveAttachment(AppointmentWithAttachment $attachment, AppointmentEntity $appointment): void
    {
        $attachment = $this->createAttachment($attachment);
        $attachment->setAppointment($appointment);

        $this->entityManager->persist($attachment);
        $this->entityManager->flush();
    }
}
