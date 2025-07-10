<?php

namespace App\Appointment\Command;

use App\DTO\Appointment;
use App\Entity\Appointment as AppointmentEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class ConfirmAppointmentCommand extends AbstractAppointmentCommand
{
    public function __construct(
        EntityManagerInterface $em,
        ObjectMapperInterface $mapper,
    ) {
        parent::__construct($em, $mapper);
    }

    public function execute(Appointment $appointment): void
    {
        /** @var AppointmentEntity $entity */
        $entity = $this->em
            ->getRepository(AppointmentEntity::class)
            ->find($appointment->identifier);

        if ($entity==false) {
            throw new NotFoundHttpException('Appointment not found');
        }

        $entity->setConfirmed($appointment->confirmed);

        $this->em->flush();
    }
}
