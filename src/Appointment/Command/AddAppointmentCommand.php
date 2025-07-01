<?php

namespace App\Appointment\Command;

use App\DTO\Appointment;
use App\Entity\Appointment as AppointmentEntity;
use App\Service\AppointmentAvailabilityChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class AddAppointmentCommand extends AbstractAppointmentCommand
{
    public function __construct(
        AppointmentAvailabilityChecker $availabilityChecker,
        EntityManagerInterface $em,
        ObjectMapperInterface $mapper,
    ) {
        parent::__construct($em, $mapper);
        $this->availabilityChecker = $availabilityChecker;
    }

    private AppointmentAvailabilityChecker $availabilityChecker;

    public function execute(Appointment $appointment): void
    {
        if ($this->availabilityChecker->isUnavailable($appointment)) {
            throw new \RuntimeException('Docteur ou collaborateur deja occupe à cette date.');
        }

        $entity = $this->mapper->map($appointment, AppointmentEntity::class);
        $this->em->persist($entity);
        $this->em->flush();
    }
}
