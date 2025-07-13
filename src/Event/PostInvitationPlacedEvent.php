<?php

declare(strict_types=1);

namespace App\Event;

use App\DTO\Invitation as InvitationDTO;
use Symfony\Contracts\EventDispatcher\Event;

class PostInvitationPlacedEvent extends Event
{
    public function __construct(private InvitationDTO $invitation)
    {
    }

    public function getInvitation(): InvitationDTO
    {
        return $this->invitation;
    }
}
