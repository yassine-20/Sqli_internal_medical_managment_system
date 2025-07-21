<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Event;

use App\DTO\Invitation as InvitationDto;
use App\DTO\TimeSlot as TimeSlotDTO;

class TimeSlotCreatedEvent extends InvitationCreatedEvent
{
    public function __construct(InvitationDto $invitation, private TimeSlotDTO $selectedTimeSlot)
    {
        parent::__construct($invitation);
    }

    public function getSelectedTimeSlot(): TimeSlotDTO
    {
        return $this->selectedTimeSlot;
    }

    public function setSelectedTimeSlot(TimeSlotDTO $selectedTimeSlot): void
    {
        $this->selectedTimeSlot = $selectedTimeSlot;
    }
}
