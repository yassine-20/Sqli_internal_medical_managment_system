<?php

namespace App\Domain\Invitation\Event;

use App\DTO\Invitation as InvitationDTO;
use App\DTO\TimeSlot as TimeSlotDTO;
use Symfony\Contracts\EventDispatcher\Event;

class InvitationReminderEvent extends Event
{
    public const TYPE_COLLABORATOR = 'collaborator';
    public const TYPE_DOCTOR = 'doctor';

    public function __construct(
        private InvitationDTO $invitation,
        private TimeSlotDTO $selectedTimeSlot,
        private string $reminderType,
    ) {
    }

    public function getSelectedTimeSlot(): TimeSlotDTO
    {
        return $this->selectedTimeSlot;
    }

    public function setSelectedTimeSlot(TimeSlotDTO $selectedTimeSlot): void
    {
        $this->selectedTimeSlot = $selectedTimeSlot;
    }

    public function getInvitation(): InvitationDTO
    {
        return $this->invitation;
    }

    public function getReminderType(): string
    {
        return $this->reminderType;
    }
}
