<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\UserAppointmentsCollectionQueryInterface;
use App\DTO\Appointment as AppointmentDto;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

final class UserAppointmentsCollectionQueryHandler extends AbstractDoctrineUserAppointmentsCollectionHandler implements UserAppointmentsCollectionQueryHandlerInterface
{
    public function __construct(EntityManagerInterface $entityManager, ObjectMapperInterface $mapper)
    {
        parent::__construct($entityManager, $mapper);
    }

    /**
     * @param UserAppointmentsCollectionQueryInterface $query
     *
     * @return AppointmentDto[]
     */
    public function handle(UserAppointmentsCollectionQueryInterface $query): array
    {
        $identifier = $query->getUserIdentifier();

        /** @var AppointmentRepository $repository */
        $repository = $this->entityManager->getRepository(Appointment::class);

        $appointments = $repository->findPastAppointmentsByCollaborator($identifier);

        return array_map(
            fn (Appointment $appointment) => $this->mapper->map($appointment, AppointmentDto::class),
            $appointments
        );
    }
}
