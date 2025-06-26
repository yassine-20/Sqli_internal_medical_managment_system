<?php

declare(strict_types=1);

namespace App\Appointment\Query\Item;

class AppointmentGetByIdentifierQueryGetItem implements AppointmentQueryGetItemInterface
{
    public function __construct(private string $identifier)
    {
    }

    public function getIdentifier(): string
    {
        return $this->identifier;
    }
}
