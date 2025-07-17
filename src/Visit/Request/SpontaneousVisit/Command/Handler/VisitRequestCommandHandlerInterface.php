<?php

namespace App\Visit\Request\SpontaneousVisit\Command\Handler;

use App\DTO\SpontaneousVisit;
use App\Visit\Request\SpontaneousVisit\Command\VisitRequestCommandInterface;

interface VisitRequestCommandHandlerInterface
{
    public function handle(VisitRequestCommandInterface $command, SpontaneousVisit $visit): void;
}
