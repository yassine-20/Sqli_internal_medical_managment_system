<?php

namespace App\Appointment\Query\Handler;

use App\Appointment\Query\GetAppointmentByIdQuery;
use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
readonly class GetAppointmentByIdHandler
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function __invoke(GetAppointmentByIdQuery $query): ?Appointment
    {
        return $this->em->getRepository(Appointment::class)->find($query->id);
    }
}
