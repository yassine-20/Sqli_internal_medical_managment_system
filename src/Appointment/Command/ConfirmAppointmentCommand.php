<?php

namespace App\Appointment\Command;

use App\DTO\Appointment;
use App\Entity\Appointment as AppointmentEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class ConfirmAppointmentCommand extends AbstractAppointmentCommand
{
    public function __construct(EntityManagerInterface $em, ObjectMapperInterface $mapper)
    {
        parent::__construct($em, $mapper);
    }

    public function execute(Appointment $input, ?Appointment $existing = null): void
    {
        $id = $input->id ?? (int) $input->identifier;

        $entity = $this->em->getRepository(AppointmentEntity::class)->find($id);

        if (!$entity) {
            return;
        }

        $entity->setConfirmed('confirm' === $input->action);

        $this->em->flush();
    }
}
