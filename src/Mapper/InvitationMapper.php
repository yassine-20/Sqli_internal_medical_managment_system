<?php

namespace App\Mapper;

use App\DTO\Invitation as InvitationDto;
use App\DTO\User;
use App\Entity\Invitation;

class InvitationMapper
{
    public function __construct(
        private AppointmentToDtoMapper $userMapper,
        private TimeSlotMapper $timeSlotMapper,
    ) {
    }

    public function toDTO(Invitation $entity): InvitationDto
    {
        $collaborator = ($this->userMapper)($entity->getCollaborator(), $entity, null);
        $doctor = ($this->userMapper)($entity->getDoctor(), $entity, null);

        return new InvitationDto(
            identifier: $entity->getId(),
            collaborator: $collaborator instanceof User ? $collaborator : null,
            doctor: $doctor instanceof User ? $doctor : null,
            collaboratorConfirmedAt: $entity->getCollaboratorConfirmedAt(),
            doctorConfirmedAt: $entity->getDoctorConfirmedAt()
        );
    }
}
