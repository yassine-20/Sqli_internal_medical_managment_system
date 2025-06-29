<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\UserAppointmentsCollectionQueryInterface;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;

final class UserAppointmentsCollectionQueryHandler extends AbstractDoctrineUserAppointmentsCollectionHandler implements UserAppointmentsCollectionQueryHandlerInterface
{
    public function handle(UserAppointmentsCollectionQueryInterface $query): array
    {
        $identifier = $query->getUserIdentifier();

        /** @var AppointmentRepository $repository */
        $repository = $this->entityManager->getRepository(Appointment::class);

        return $repository->findPastAppointmentsByCollaborator($identifier);
    }
}
