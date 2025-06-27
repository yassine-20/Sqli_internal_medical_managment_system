<?php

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
