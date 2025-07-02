<?php

namespace App\Appointment\Query\Item\Handler;

use App\Appointment\Query\Item\AppointmentQueryGetItemInterface;
use App\DTO\Appointment as AppointmentDTO;
use App\Entity\Appointment as AppointmentEntity;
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

    public function handle(AppointmentQueryGetItemInterface $query): AppointmentDTO
    {
        $repository = $this->manager->getRepository(AppointmentEntity::class);

        /** @var AppointmentEntity|null $appointment */
        $appointment = $repository->find($query->getIdentifier());

        if (!$appointment) {
            throw new NotFoundHttpException('No such object found.');
        }

        /** @var AppointmentDTO $dto */
        $dto = $this->objectMapper->map($appointment, AppointmentDTO::class);

        return $dto;
    }
}
