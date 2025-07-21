<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Command\Handler;

use App\Domain\TimeSlot\Command\ConfirmTimeSlotCommandInterface;
use App\Entity\TimeSlot;

class DefaultConfirmCommandHandler implements ConfirmTimeSlotCommandHandlerInterface
{
    public function handle(ConfirmTimeSlotCommandInterface $command, TimeSlot $timeSlot): void
    {
        $command->execute($timeSlot);
    }
}
