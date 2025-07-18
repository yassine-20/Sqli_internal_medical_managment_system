<?php

namespace App\Appointment\Command;

use App\DTO\Appointment as AppointmentDTO;
use App\Entity\Appointment as AppointmentEntity;
use App\Service\AppointmentAvailabilityChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class AddAppointmentCommand
{
    private EntityManagerInterface $em;
    private ObjectMapperInterface $mapper;
    private AppointmentAvailabilityChecker $availabilityChecker;

    public function __construct(
        AppointmentAvailabilityChecker $availabilityChecker,
        EntityManagerInterface $em,
        ObjectMapperInterface $mapper,
    ) {
        $this->availabilityChecker = $availabilityChecker;
        $this->em = $em;
        $this->mapper = $mapper;
    }

    public function execute(AppointmentDTO $appointmentDto): void
    {
        if ($this->availabilityChecker->isUnavailable($appointmentDto)) {
            throw new \RuntimeException('Doctor or collaborator already booked at this time.');
        }

        $appointmentEntity = $this->mapper->map($appointmentDto, AppointmentEntity::class);
        $this->em->persist($appointmentEntity);
        $this->em->flush();
    }
}
