<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Event;

use App\Entity\TimeSlot as TimeSlotEntity;
use Symfony\Contracts\EventDispatcher\Event;

class PreTimeSlotConfirmedEvent extends Event
{
    public function __construct(private TimeSlotEntity $timeSlot)
    {
    }

    public function getTimeSlot(): TimeSlotEntity
    {
        return $this->timeSlot;
    }

    public function setTimeSlot(TimeSlotEntity $timeSlot): void
    {
        $this->timeSlot = $timeSlot;
    }
}
