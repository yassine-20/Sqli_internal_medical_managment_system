<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsByDateQueryInterface;
use App\Appointment\Query\Collection\AppointmentsQueryInterface;
use App\DTO\Appointment as AppointmentDto;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class GetAppointmentsByDateQueryHandler extends AbstractDoctrineUserAppointmentsCollectionHandler implements BaseAppointmentsCollectionQueryHandlerInterface
{
    public function __construct(EntityManagerInterface $entityManager, ObjectMapperInterface $mapper)
    {
        parent::__construct($entityManager, $mapper);
    }

    /**
     * @return AppointmentDto[]
     */
    public function handleByTime(AppointmentsByDateQueryInterface $query): array
    {
        /** @var AppointmentRepository $repository */
        $repository = $this->entityManager->getRepository(Appointment::class);
        $startDate = $query->getCustomDate('midnight');
        $endDate = $query->getCustomDate('23:59');
        $appointments = $repository->findConfirmedBetween(
            $startDate,
            $endDate,
        );

        return array_map(
            fn (Appointment $appointment) => $this->mapper->map($appointment, AppointmentDto::class),
            $appointments
        );
    }

    public function handle(AppointmentsQueryInterface $query): array
    {
        return [];
    }
}
