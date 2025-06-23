<?php

namespace App\Appointment\Command;

use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class EditAppointmentCommand extends AbstractAppointmentCommand
{
    public function __construct(
        EntityManagerInterface $em,
        ObjectMapperInterface $mapper,
        private readonly int $appointmentId,
    ) {
        parent::__construct($em, $mapper);
    }

    public function execute(AppointmentInput $appointment): void
    {
        $entity = $this->em->getRepository(Appointment::class)->find($this->appointmentId);
        $this->mapper->map($appointment, $entity);
        $this->em->flush();
    }
}
