<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Event;

use App\Entity\Invitation;
use App\Entity\TimeSlot;
use Symfony\Contracts\EventDispatcher\Event;

class TimeSlotFullyConfirmedEvent extends Event
{
    public function __construct(private TimeSlot $timeSlot)
    {
    }

    public function getTimeSlot(): TimeSlot
    {
        return $this->timeSlot;
    }

    public function setTimeSlot(TimeSlot $timeSlot): void
    {
        $this->timeSlot = $timeSlot;
    }

    public function getInvitation(): Invitation
    {
        return $this->timeSlot->getInvitation();
    }
}
