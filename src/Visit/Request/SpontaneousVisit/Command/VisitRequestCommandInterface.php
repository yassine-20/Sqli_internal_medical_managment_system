<?php

namespace App\Visit\Request\SpontaneousVisit\Command;

use App\DTO\SpontaneousVisit;

interface VisitRequestCommandInterface
{
    public function execute(SpontaneousVisit $visit): void;
}
