<?php

namespace App\Visit\Request\SpontaneousVisit\Command\Handler;

use App\DTO\SpontaneousVisit;
use App\Visit\Request\SpontaneousVisit\Command\SpontaneousVisitCommandInterface;

interface SpontaneousVisitCommandHandlerInterface
{
    public function handle(SpontaneousVisitCommandInterface $command, SpontaneousVisit $visit): void;
}
