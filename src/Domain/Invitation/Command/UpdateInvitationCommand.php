<?php

namespace App\Domain\Invitation\Command;

use App\Entity\Invitation;

class UpdateInvitationCommand extends AbstractInvitationCommand
{
    public function execute(Invitation $invitation): void
    {
        foreach ($invitation->getTimeSlots() as $timeSlot) {
            $timeSlot->setInvitation($invitation);
        }
        $this->entityManager->flush();
    }
}
