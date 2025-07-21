<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Command;

use App\Entity\TimeSlot;

interface ConfirmTimeSlotCommandInterface
{
    public function execute(TimeSlot $timeSlot): void;
}
