<?php

namespace App\Domain\Invitation\Event;

use App\DTO\Invitation as InvitationDto;
use Symfony\Contracts\EventDispatcher\Event;

class InvitationCreatedEvent extends Event
{
    public function __construct(private InvitationDto $invitation)
    {
    }

    public function getInvitation(): InvitationDto
    {
        return $this->invitation;
    }

    public function setInvitation(InvitationDto $invitation): void
    {
        $this->invitation = $invitation;
    }
}
