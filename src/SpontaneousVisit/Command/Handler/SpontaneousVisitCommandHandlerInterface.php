<?php

namespace App\SpontaneousVisit\Command\Handler;

use App\DTO\SpontaneousVisit;
use App\SpontaneousVisit\Command\SpontaneousVisitCommandInterface;

interface SpontaneousVisitCommandHandlerInterface
{
    public function handle(SpontaneousVisitCommandInterface $command, SpontaneousVisit $visit): void;
}
