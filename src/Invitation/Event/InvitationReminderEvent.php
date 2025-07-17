<?php

namespace App\Invitation\Event;

use App\DTO\Invitation as InvitationDTO;
use Symfony\Contracts\EventDispatcher\Event;

class InvitationReminderEvent extends Event
{
    public const TYPE_COLLABORATOR = 'collaborator';
    public const TYPE_DOCTOR = 'doctor';

    public function __construct(
        private InvitationDTO $invitation,
        private string $reminderType, // Use self::TYPE_COLLABORATOR or self::TYPE_DOCTOR
        private string $collaboratorName = 'Zakariae', // TODO: get from CollabRepository
        private string $doctorName = 'Issam', // TODO: get from DocRepository
    ) {
    }

    public function getInvitation(): InvitationDTO
    {
        return $this->invitation;
    }

    public function getReminderType(): string
    {
        return $this->reminderType;
    }

    public function getCollaboratorName(): string
    {
        return $this->collaboratorName;
    }

    public function getDoctorName(): string
    {
        return $this->doctorName;
    }
}
