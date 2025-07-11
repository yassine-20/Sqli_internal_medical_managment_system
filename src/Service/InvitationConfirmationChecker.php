<?php

namespace App\Service;

use App\Entity\Invitation;


class InvitationConfirmationChecker{
    public function __construct()
    {
    }

    public function isExpired(Invitation $invitation, int $hours = 24): bool
    {
        return new \DateTimeImmutable() > $invitation->getCreatedAt()->modify("+{$hours} hours");
    }

    public function isCollaboratorConfirmed(Invitation $invitation): bool
    {
        return $invitation->getCollaboratorConfirmedAt() !== null;
    }

    public function isDoctorConfirmed(Invitation $invitation): bool
    {
        return $invitation->getDoctorConfirmedAt() !== null;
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


