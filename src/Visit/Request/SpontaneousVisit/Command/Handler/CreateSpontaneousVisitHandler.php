<?php

namespace App\Visit\Request\SpontaneousVisit\Command\Handler;

use App\DTO\SpontaneousVisit;
use App\Visit\Request\SpontaneousVisit\Command\VisitRequestCommandInterface;

final class CreateSpontaneousVisitHandler implements VisitRequestCommandHandlerInterface
{
    public function handle(VisitRequestCommandInterface $command, SpontaneousVisit $visit): void
    {
        $command->execute($visit);
    }
}
