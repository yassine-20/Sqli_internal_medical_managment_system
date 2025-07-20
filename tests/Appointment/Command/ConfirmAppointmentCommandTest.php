<?php

namespace App\Tests\Appointment\Command;

use App\Appointment\Command\ConfirmAppointmentCommand;
use App\DTO\Appointment;
use App\Entity\Appointment as AppointmentEntity;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class ConfirmAppointmentCommandTest extends TestCase
{
    private $entityManager;
    private $mapper;
    private ConfirmAppointmentCommand $command;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->mapper = $this->createMock(ObjectMapperInterface::class);

        $this->command = new ConfirmAppointmentCommand(
            $this->entityManager,
            $this->mapper
        );
    }

    public function testExecuteSetsConfirmedTrueWhenActionIsConfirm(): void
    {
        $appointmentDto = new Appointment();
        $appointmentDto->identifier = '123';
        $appointmentDto->action = 'confirm';

        $appointmentEntity = $this->createMock(AppointmentEntity::class);

        // Fix: Use EntityRepository instead of ObjectRepository
        $repository = $this->createMock(EntityRepository::class);
        $repository->expects($this->once())
            ->method('find')
            ->with(123)
            ->willReturn($appointmentEntity);

        $this->entityManager->expects($this->once())
            ->method('getRepository')
            ->with(AppointmentEntity::class)
            ->willReturn($repository);

        $appointmentEntity->expects($this->once())
            ->method('setConfirmed')
            ->with(true);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->command->execute($appointmentDto);
    }

    public function testExecuteSetsConfirmedFalseWhenActionIsDecline(): void
    {
        $appointmentDto = new Appointment();
        $appointmentDto->identifier = '456';
        $appointmentDto->action = 'decline';

        $appointmentEntity = $this->createMock(AppointmentEntity::class);

        // Fix: Use EntityRepository instead of ObjectRepository
        $repository = $this->createMock(EntityRepository::class);
        $repository->expects($this->once())
            ->method('find')
            ->with(456)
            ->willReturn($appointmentEntity);

        $this->entityManager->expects($this->once())
            ->method('getRepository')
            ->with(AppointmentEntity::class)
            ->willReturn($repository);

        $appointmentEntity->expects($this->once())
            ->method('setConfirmed')
            ->with(false);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->command->execute($appointmentDto);
    }

    public function testExecuteDoesNothingIfEntityNotFound(): void
    {
        $appointmentDto = new Appointment();
        $appointmentDto->identifier = '999';
        $appointmentDto->action = 'confirm';

        // Fix: Use EntityRepository instead of ObjectRepository
        $repository = $this->createMock(EntityRepository::class);
        $repository->expects($this->once())
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $this->entityManager->expects($this->once())
            ->method('getRepository')
            ->with(AppointmentEntity::class)
            ->willReturn($repository);

        $this->entityManager->expects($this->never())
            ->method('flush');

        $this->command->execute($appointmentDto);
    }
}
