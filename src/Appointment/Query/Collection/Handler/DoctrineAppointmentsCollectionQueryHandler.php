<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsCollectionQueryInterface;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineAppointmentsCollectionQueryHandler implements AppointmentsCollectionQueryHandlerInterface
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function handle(AppointmentsCollectionQueryInterface $query): array
    {
        $identifier = $query->getUserIdentifier();

        /** @var AppointmentRepository $repository */
        $repository = $this->entityManager->getRepository(Appointment::class);

        return $repository->findPastAppointmentsByCollaborator($identifier);
    }
}
