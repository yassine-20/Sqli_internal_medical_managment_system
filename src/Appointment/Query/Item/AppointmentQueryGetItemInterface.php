<?php

declare(strict_types=1);

namespace App\Appointment\Query\Item;

interface AppointmentQueryGetItemInterface
{
    public function getIdentifier(): string;
}
