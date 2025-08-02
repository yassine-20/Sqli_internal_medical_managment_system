<?php

declare(strict_types=1);

namespace App\Domain\Calendar\Handler;

use App\Domain\Calendar\Query\GetEventsQuery;
use App\Entity\Appointment;

interface GetEventsQueryHandlerInterface
{
    /**
     * @return Appointment[]
     */
    public function handle(GetEventsQuery $query): iterable;
}
