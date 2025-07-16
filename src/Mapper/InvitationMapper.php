<?php

namespace App\Mapper;

use App\DTO\Invitation as InvitationDto;
use App\Entity\Invitation;

class InvitationMapper
{
    public function toEntity(InvitationDto $dto): Invitation
    {
        $entity = new Invitation();

        $entity->setCollabEmail($dto->collabEmail);
        $entity->setDocEmail($dto->docEmail);
        $entity->setCollaboratorId($dto->collaboratorId);
        $entity->setDoctorId($dto->doctorId);
        $entity->setSelectedSlot($dto->selectedSlot);

        // Handle confirmation timestamps
        if (null !== $dto->collaboratorConfirmedAt) {
            $entity->confirmByCollaborator();
        }

        if (null !== $dto->doctorConfirmedAt) {
            $entity->confirmByDoctor();
        }

        return $entity;
    }

    public function toDTO(Invitation $entity): InvitationDto
    {
        return new InvitationDto(
            id: $entity->getId(),
            collabEmail: $entity->getCollabEmail(),
            docEmail: $entity->getDocEmail(),
            collaboratorId: $entity->getCollaboratorId(),
            doctorId: $entity->getDoctorId(),
            selectedSlot: $entity->getSelectedSlot(),
            collaboratorConfirmedAt: $entity->isCollaboratorConfirmed() ? new \DateTimeImmutable() : null,
            doctorConfirmedAt: $entity->isDoctorConfirmed() ? new \DateTimeImmutable() : null
        );
    }
}
