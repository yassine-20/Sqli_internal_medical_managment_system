<?php

namespace App\Appointment\Query\Item\Handler;

use App\Appointment\Query\Item\AppointmentQueryGetItemInterface;
use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

final readonly class DoctrineAppointmentGetItemQueryHandler implements AppointmentGetItemQueryHandlerInterface
{
    public function __construct(
        private EntityManagerInterface $manager,
        private ObjectMapperInterface $objectMapper,
    ) {
    }

    public function handle(AppointmentQueryGetItemInterface $query): AppointmentInput
    {
        $repository = $this->manager->getRepository(Appointment::class);
        $appointment = $repository->find($query->getIdentifier());

        if (!$appointment) {
            throw new NotFoundHttpException('No such object found.');
        }

        $dto = $this->objectMapper->map($appointment);
        $dto->id = $appointment->getId();

        return $dto;
    }
}
