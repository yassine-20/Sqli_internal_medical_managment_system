<?php

namespace App\Appointment\Command;

use App\Appointment\Command\Interface\AppointmentCommandInterface;
use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

readonly class AddAppointmentCommand implements AppointmentCommandInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private ObjectMapperInterface $mapper,
    ) {
    }

    public function execute(AppointmentInput $appointment): void
    {
        $entity = $this->mapper->map($appointment, Appointment::class);
        $this->em->persist($entity);
        $this->em->flush();
    }
}
