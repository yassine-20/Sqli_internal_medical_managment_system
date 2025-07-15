<?php

namespace App\Visit\Request\SpontaneousVisit\Command;

use App\DTO\SpontaneousVisit;

interface SpontaneousVisitCommandInterface
{
    public function execute(SpontaneousVisit $visit): void;
}
