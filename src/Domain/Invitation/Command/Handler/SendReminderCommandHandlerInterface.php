<?php

namespace App\Domain\Invitation\Command\Handler;

use App\Domain\Invitation\Command\SendReminderCommand;
use App\Entity\TimeSlot;

interface SendReminderCommandHandlerInterface
{
    public function handler(SendReminderCommand $command, TimeSlot $timeSlot, string $type): void;
}
