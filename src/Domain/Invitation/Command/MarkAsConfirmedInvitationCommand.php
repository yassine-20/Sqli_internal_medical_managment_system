<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command;

use App\Entity\Invitation;

class MarkAsConfirmedInvitationCommand extends AbstractInvitationCommand
{
    public function execute(Invitation $invitation): void
    {
        $invitation->markAsFullyConfirmed();
        $this->entityManager->persist($invitation);
        $this->entityManager->flush();
    }
}
