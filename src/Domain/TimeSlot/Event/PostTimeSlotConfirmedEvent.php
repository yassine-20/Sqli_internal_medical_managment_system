<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Event;

use App\Entity\TimeSlot;
use Symfony\Contracts\EventDispatcher\Event;

class PostTimeSlotConfirmedEvent extends Event
{
    public function __construct(
        private TimeSlot $timeSlot,
    ) {
    }

    public function getTimeSlot(): TimeSlot
    {
        return $this->timeSlot;
    }
}
