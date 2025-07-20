<?php

namespace App\Appointment\Command;

use App\DTO\Appointment;
use App\Entity\Appointment as AppointmentEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class ConfirmAppointmentCommand
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ObjectMapperInterface $mapper,
    ) {
    }

    public function execute(Appointment $appointmentDto): void
    {
        // Use the Entity class, not the DTO class
        $repository = $this->entityManager->getRepository(AppointmentEntity::class);
        $appointmentEntity = $repository->find($appointmentDto->identifier);

        if (!$appointmentEntity) {
            return;
        }

        $confirmed = 'confirm' === $appointmentDto->action;
        $appointmentEntity->setConfirmed($confirmed);

        $this->entityManager->flush();
    }
}
