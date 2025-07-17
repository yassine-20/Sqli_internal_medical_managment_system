<?php

namespace App\Invitation\Event;

use App\DTO\Invitation as InvitationDto;
use Symfony\Contracts\EventDispatcher\Event;

class VisitFullyConfirmedEvent extends Event
{
    public function __construct(
        private InvitationDto $invitation,
        private string $collaboratorName = 'Zakariae', // TODO: get from CollabRepository
        private readonly string $doctorName = 'Issam', // TODO: get from DocRepository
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
}
