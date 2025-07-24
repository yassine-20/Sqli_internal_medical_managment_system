<?php

namespace App\Domain\Invitation\Command;

use App\Entity\Invitation;
use App\Entity\TimeSlot;

interface SendReminderCommandInterface
{
    public function execute(TimeSlot $timeSlot, string $type): void;
}