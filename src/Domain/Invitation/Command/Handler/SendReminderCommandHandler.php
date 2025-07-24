<?php

namespace App\Domain\Invitation\Command\Handler;

use App\Domain\Invitation\Command\SendReminderCommandInterface;
use App\Entity\Invitation;
use App\Entity\TimeSlot;

class SendReminderCommandHandler implements SendReminderCommandHandlerInterface

{
    public function handler(SendReminderCommandInterface $command, TimeSlot $timeSlot, string $type): void
    {
        $command->execute($timeSlot, $type);
    }
}
