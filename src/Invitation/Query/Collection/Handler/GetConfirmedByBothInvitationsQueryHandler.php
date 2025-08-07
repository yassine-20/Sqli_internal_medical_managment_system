<?php

namespace App\Invitation\Query\Collection\Handler;

use App\DTO\Appointment as AppointmentDTO;
use App\DTO\ConfirmedInvitation;
use App\DTO\ConfirmedTimeSlot;
use App\Entity\Appointment;
use App\Invitation\Query\Collection\InvitationCollectionQueryInterface;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

final readonly class GetConfirmedByBothInvitationsQueryHandler implements InvitationCollectionQueryHandlerInterface
{
    public function __construct(
        private ObjectMapperInterface $objectMapper,
        private EntityManagerInterface $em,
    ) {
    }

    public function handle(InvitationCollectionQueryInterface $query): array
    {
        /** @var AppointmentRepository $repository */
        $repository = $this->em->getRepository(Appointment::class);

        $confirmedAppointments = $repository->getConfirmedAppointments();

        $output = [];

        /** @var Appointment $item */
        foreach ($confirmedAppointments as $item) {
            $output[] = $this->doBuildConfirmedInvitationObject($item);
        }

        return $output;
    }

    /**
     * Creates internally a **Confirmed Invitation** instance from an Appointment.
     * Note: An Appointment is only created when the collaborator and the doctor has confirmed the same timeslot.
     *  -> a confirmed TimeSlot = Appointment = Confirmed Invitation (confirmedByDoctor = confirmedByCollaborator = true).
     */
    private function doBuildConfirmedInvitationObject(Appointment $input): ConfirmedInvitation
    {
        /** @var AppointmentDTO $invitationDTO */
        $dtoInstance = $this->objectMapper->map($input, AppointmentDTO::class);

        $object = new ConfirmedInvitation();
        $object->identifier = $dtoInstance->identifier;
        $object->doctor = $dtoInstance->doctor;
        $object->collaborator = $dtoInstance->collaborator;

        $object->confirmedTimeSlot = new ConfirmedTimeSlot();
        $object->confirmedTimeSlot->day = $input->getTimeSlot()->getDay();
        $object->confirmedTimeSlot->fromTime = $input->getTimeSlot()->getStartTime();
        $object->confirmedTimeSlot->toTime = $input->getTimeSlot()->getEndTime();

        return $object;
    }
}
