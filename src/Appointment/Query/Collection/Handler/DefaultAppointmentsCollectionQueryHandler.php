<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsQueryInterface;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;

class DefaultAppointmentsCollectionQueryHandler extends AbstractDoctrineUserAppointmentsCollectionHandler implements BaseAppointmentsCollectionQueryHandlerInterface
{
    /**
     * @return Appointment[]
     */
    public function handle(AppointmentsQueryInterface $query): array
    {
        /** @var AppointmentRepository $repository */
        $repository = $this->entityManager->getRepository(Appointment::class);

        return $repository->findAllAppointments();
    }
}
