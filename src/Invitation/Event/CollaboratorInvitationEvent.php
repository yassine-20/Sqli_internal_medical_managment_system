<?php

namespace App\Invitation\Event;

use App\DTO\Invitation as InvitationDto;
use Symfony\Contracts\EventDispatcher\Event;

class CollaboratorInvitationEvent extends Event
{
    public function __construct(
        private InvitationDto $invitation,
        private readonly string $collaboratorName = 'Zakariae', // TODO: get from CollabRepository
    ) {
    }

    public function getInvitation(): InvitationDto
    {
        return $this->invitation;
    }

    public function setInvitation(InvitationDto $invitation): void
    {
        $this->invitation = $invitation;
    }

    public function getCollaboratorName(): string
    {
        return $this->collaboratorName;
    }
}
