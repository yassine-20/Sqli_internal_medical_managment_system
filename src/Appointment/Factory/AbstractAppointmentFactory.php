<?php

declare(strict_types=1);

namespace App\Appointment\Factory;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\AppointmentCommandInterface;
use App\Appointment\Command\Handler\AppointmentCommandHandlerInterface;
use App\Appointment\Command\Handler\DefaultHandler;
use App\DTO\Appointment as AppointmentDTO;
use App\Entity\TimeSlot;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

abstract class AbstractAppointmentFactory
{
    public function __construct(
        #[Autowire(service: AddAppointmentCommand::class)] private AppointmentCommandInterface $command,
        #[Autowire(service: DefaultHandler::class)] private AppointmentCommandHandlerInterface $handler,
    ) {
    }

    abstract public function createAppointmentFromTimeSlot(TimeSlot $timeSlot): AppointmentDTO;

    public function save(TimeSlot $timeSlot): void
    {
        $output = $this->createAppointmentFromTimeSlot($timeSlot);

        $this->handler->handle($this->command, $output);
    }
}
