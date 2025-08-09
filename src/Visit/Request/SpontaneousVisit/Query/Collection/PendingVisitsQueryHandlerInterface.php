<?php

namespace App\Visit\Request\SpontaneousVisit\Query\Collection;

use App\Visit\Request\SpontaneousVisit\Query\PendingVisitsQueryInterface;

interface PendingVisitsQueryHandlerInterface
{
    public function handle(PendingVisitsQueryInterface $query): array;
}