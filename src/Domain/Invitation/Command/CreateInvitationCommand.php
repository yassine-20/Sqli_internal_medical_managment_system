<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command;

use App\Entity\Invitation as InvitationEntity;

class CreateInvitationCommand extends AbstractInvitationCommand
{
    public function execute(InvitationEntity $invitation): void
    {
        foreach ($invitation->getTimeSlots() as $timeSlot) {
            $timeSlot->setInvitation($invitation);
            $this->entityManager->persist($timeSlot);
        }

        $this->entityManager->persist($invitation);
        $this->entityManager->flush();
    }
}
