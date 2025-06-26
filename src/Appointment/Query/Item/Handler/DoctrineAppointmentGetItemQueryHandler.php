<?php

declare(strict_types=1);

namespace App\Appointment\Query\Item\Handler;

use App\Appointment\Query\Item\AppointmentQueryGetItemInterface;
use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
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
        /** @var AppointmentRepository $repository */
        $repository = $this->manager->getRepository(Appointment::class);

        /** @var Appointment|null $appointmentEntity */
        $appointmentEntity = $repository->find($query->getIdentifier());

        if (null === $appointmentEntity) {
            throw new NotFoundHttpException('No such object found.');
        }

        return $this->objectMapper->map($appointmentEntity);
    }
}
