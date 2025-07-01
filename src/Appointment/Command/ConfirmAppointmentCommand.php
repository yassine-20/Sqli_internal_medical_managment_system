<?php

namespace App\Appointment\Command;

use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class ConfirmAppointmentCommand extends AbstractAppointmentCommand
{
    public function __construct(
        EntityManagerInterface $em,
        ObjectMapperInterface $objectMapper,
    ) {
        parent::__construct($em, $objectMapper);
    }

    public function execute(AppointmentInput $appointment): void
    {
        $id = $appointment->id ?? (int) $appointment->identifier;

        $entity = $this->em->getRepository(Appointment::class)->find($id);
        if (!$entity) {
            return;
        }

        $entity->setConfirmed('confirm' === $appointment->action);
        $this->em->flush();
    }
}
