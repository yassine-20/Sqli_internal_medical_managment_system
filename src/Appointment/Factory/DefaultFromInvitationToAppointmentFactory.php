<?php

declare(strict_types=1);

namespace App\Appointment\Factory;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\AppointmentCommandInterface;
use App\Appointment\Command\Handler\AppointmentCommandHandlerInterface;
use App\Appointment\Command\Handler\DefaultHandler;
use App\DTO\Appointment as AppointmentDTO;
use App\Entity\TimeSlot;
use App\Profile\Query\GetUserProfileQuery;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use App\Service\Utils\Date\BuildDate;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class DefaultFromInvitationToAppointmentFactory extends AbstractAppointmentFactory
{
    public function __construct(
        #[Autowire(service: AddAppointmentCommand::class)] AppointmentCommandInterface $command,
        #[Autowire(service: DefaultHandler::class)] AppointmentCommandHandlerInterface $handler,
        private ProfileQueryHandlerInterface $queryHandler,
        private BuildDate $buildDate,
    ) {
        parent::__construct($command, $handler);
    }

    public function createAppointmentFromTimeSlot(TimeSlot $timeSlot): AppointmentDTO
    {
        $outputObject = new AppointmentDTO();

        $outputObject->collaborator = $this->queryHandler->handle(new GetUserProfileQuery($timeSlot->getInvitation()->getCollaborator()));
        $outputObject->doctor = $this->queryHandler->handle(new GetUserProfileQuery($timeSlot->getInvitation()->getDoctor()));
        $outputObject->visitType = 'annual'; // @TODO we need to automatically get the correct invitation type

        $outputObject->timeSlotId = $timeSlot->getId();

        $outputObject->startTime = $this->buildDate->buildDatetimeFrom(
            $timeSlot->getDay(),
            $timeSlot->getStartTime()
        );

        $outputObject->endTime = $this->buildDate->buildDatetimeFrom(
            $timeSlot->getDay(),
            $timeSlot->getEndTime()
        );

        return $outputObject;
    }
}
