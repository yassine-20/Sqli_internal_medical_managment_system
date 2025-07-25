<?php

declare(strict_types=1);

namespace App\Twig\Extension;

use App\Entity\Invitation as InvitationEntity;
use App\Entity\TimeSlot;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class InvitationExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('is_fully_confirmed', [$this, 'checkConfirmation']),
            new TwigFilter('is_confirmed_by_doctor', [$this, 'checkConfirmationByDoctor']),
            new TwigFilter('is_not_confirmed', [$this, 'checkUnconfirmed']),
        ];
    }

    public function checkUnconfirmed(InvitationEntity $invitation): bool
    {
        $noTimeSlotConfirmedByCollaborator = $invitation->getTimeSlots()
            ->filter(fn (TimeSlot $item) => !$item->needsConfirmationByCollaborator());

        return !$noTimeSlotConfirmedByCollaborator->isEmpty();
    }

    public function checkConfirmation(InvitationEntity $invitation): bool
    {
        return $this->isConfirmed($invitation) === true;
    }

    public function checkConfirmationByDoctor(InvitationEntity $invitation): bool
    {
        $confirmedTimeSlots= $invitation->getTimeSlots()
            ->filter(fn (TimeSlot $item) => $item->isConfirmedByCollaborator() && $item->isConfirmedByDoctor() !== true)
        ;

        return !$confirmedTimeSlots->isEmpty();
    }

    /**
     * returns true when the invitation has at least one timeslot is confirmed by the doctor *AND* the collaborator.
     *
     * @param InvitationEntity $invitation
     *
     * @return bool
     */
    private function isConfirmed(InvitationEntity $invitation): bool
    {
        return !$invitation->getTimeSlots()
            ->filter(fn (TimeSlot $item) => $item->isConfirmedByCollaborator() && $item->isConfirmedByDoctor())
            ->isEmpty();
    }
}
