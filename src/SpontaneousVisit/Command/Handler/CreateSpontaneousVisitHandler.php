<?php

namespace App\SpontaneousVisit\Command\Handler;

use App\DTO\SpontaneousVisit;
use App\SpontaneousVisit\Command\SpontaneousVisitCommandInterface;

final class CreateSpontaneousVisitHandler implements SpontaneousVisitCommandHandlerInterface
{
    public function handle(SpontaneousVisitCommandInterface $command, SpontaneousVisit $visit): void
    {
        $command->execute($visit);
    }
}
