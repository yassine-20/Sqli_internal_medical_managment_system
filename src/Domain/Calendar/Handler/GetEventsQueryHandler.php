<?php

declare(strict_types=1);

namespace App\Domain\Calendar\Handler;

use App\Domain\Calendar\Query\GetEventsQuery;
use App\Entity\Appointment;
use App\Entity\Appointment as AppointmentEntity;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;

class GetEventsQueryHandler implements GetEventsQueryHandlerInterface
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /**
     * @return Appointment[]
     */
    public function handle(GetEventsQuery $query): iterable
    {
        /** @var AppointmentRepository $repository */
        $repository = $this->entityManager->getRepository(AppointmentEntity::class);

        return $repository->getAppointmentsBetweenDates(
            type: $query->getType(),
            start: $query->getFrom(),
            end: $query->getTo(),
            doctor: $query->getDoctor(),
            collaborator: $query->getCollaborator(),
        );
    }
}
