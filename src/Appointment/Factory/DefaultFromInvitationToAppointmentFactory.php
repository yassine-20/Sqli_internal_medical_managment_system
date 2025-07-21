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
use App\Profile\Query\Handler\GetUserFromLdapQueryHandler;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class DefaultFromInvitationToAppointmentFactory extends AbstractAppointementFactory
{
    public function __construct(
        #[Autowire(service: AddAppointmentCommand::class)] AppointmentCommandInterface $command,
        #[Autowire(service: DefaultHandler::class)] AppointmentCommandHandlerInterface $handler,
        #[Autowire(service: GetUserFromLdapQueryHandler::class)] private ProfileQueryHandlerInterface $queryHandler,
    ) {
        parent::__construct($command, $handler);
    }

    public function createAppoinmentFromTimeSlot(TimeSlot $timeSlot): AppointmentDTO
    {
        $outputObject = new AppointmentDTO();

        $outputObject->collaborator = $this->queryHandler->handle(new GetUserProfileQuery($timeSlot->getInvitation()->getCollaborator()));
        $outputObject->doctor = $this->queryHandler->handle(new GetUserProfileQuery($timeSlot->getInvitation()->getDoctor()));
        $outputObject->visitType = 'annual';

        $date = \DateTime::createFromFormat(
            'Y-m-d H:i',
            \sprintf(
                '%s %s',
                $timeSlot->getDay()->format('Y-m-d'), $timeSlot->getStartTime()->format('H:i')
            ),
        );

        $outputObject->visitDate = $date;

        return $outputObject;
    }
}
