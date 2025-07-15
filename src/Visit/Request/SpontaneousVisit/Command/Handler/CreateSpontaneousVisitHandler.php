<?php

namespace App\Visit\Request\SpontaneousVisit\Command\Handler;

use App\DTO\SpontaneousVisit;
use App\Visit\Request\SpontaneousVisit\Command\SpontaneousVisitCommandInterface;

final class CreateSpontaneousVisitHandler implements SpontaneousVisitCommandHandlerInterface
{
    public function handle(SpontaneousVisitCommandInterface $command, SpontaneousVisit $visit): void
    {
        $command->execute($visit);
    }
}
