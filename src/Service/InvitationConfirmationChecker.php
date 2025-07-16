<?php

namespace App\Service;

use App\Entity\Invitation;

class InvitationConfirmationChecker
{
    public function __construct()
    {
    }

    public function isCollaboratorConfirmed(Invitation $invitation): bool
    {
        return null !== $invitation->getCollaboratorConfirmedAt();
    }

    public function isDoctorConfirmed(Invitation $invitation): bool
    {
        return null !== $invitation->getDoctorConfirmedAt();
    }

    public function isFullyConfirmed(Invitation $invitation): bool
    {
        return $this->isCollaboratorConfirmed($invitation) && $this->isDoctorConfirmed($invitation);
    }

    public function confirmByCollaborator(Invitation $invitation): void
    {
        $invitation->setCollaboratorConfirmedAt(new \DateTimeImmutable());
    }

    public function confirmByDoctor(Invitation $invitation): void
    {
        $invitation->setDoctorConfirmedAt(new \DateTimeImmutable());
    }
}
