<?php

namespace App\Appointment\Command;

use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class DeleteAppointmentCommand extends AbstractAppointmentCommand
{
    public function __construct(
        EntityManagerInterface $em,
        ObjectMapperInterface $mapper,
        private readonly int $appointmentId,
    ) {
        parent::__construct($em, $mapper);
    }

    public function execute(mixed $appointment = null): void
    {
        $entity = $this->em->getRepository(Appointment::class)->find($this->appointmentId);

        $this->em->remove($entity);
        $this->em->flush();
    }
}
