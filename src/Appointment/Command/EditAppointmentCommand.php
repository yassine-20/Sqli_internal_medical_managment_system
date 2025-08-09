<?php

namespace App\Appointment\Command;

use App\DTO\Appointment as AppointmentDto;
use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class EditAppointmentCommand extends AbstractAppointmentCommand
{
    public function __construct(
        EntityManagerInterface $em,
        ObjectMapperInterface $mapper,
    ) {
        parent::__construct($em, $mapper);
    }

    public function execute(AppointmentDto $appointment): void
    {
        $appointmentIdentifier = $appointment->identifier;

        /** @var Appointment|null $entity */
        $entity = $this->em
            ->getRepository(Appointment::class)
            ->find($appointmentIdentifier);

        if (!$entity) {
            throw new NotFoundHttpException('Appointment not found');
        }

        $entity->setModificationReason($appointment->modificationReason);

        $this->em->flush();
    }
}
