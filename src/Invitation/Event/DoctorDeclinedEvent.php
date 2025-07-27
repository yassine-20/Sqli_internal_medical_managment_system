<?php

namespace App\Invitation\Event;

use App\DTO\Invitation as InvitationDto;
use Symfony\Contracts\EventDispatcher\Event;

class DoctorDeclinedEvent extends Event
{
    public function __construct(
        private InvitationDto $invitation,
        private string $collaboratorName = 'Zakariae',
        private string $doctorName = 'Issam',
        private string $declineReason = 'Aucune raison fournie',
    ) {
    }

    public function getInvitation(): InvitationDto
    {
        return $this->invitation;
    }

    public function getCollaboratorName(): string
    {
        return $this->collaboratorName;
    }

    public function getDoctorName(): string
    {
        return $this->doctorName;
    }

    public function getDeclineReason(): ?string
    {
        return $this->declineReason;
    }
}
