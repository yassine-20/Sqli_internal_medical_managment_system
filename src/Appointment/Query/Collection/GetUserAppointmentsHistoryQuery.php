<?php

namespace App\Appointment\Query\Collection;

final readonly class GetUserAppointmentsHistoryQuery implements AppointmentsCollectionQueryInterface
{
    public function __construct(private string $userIdentifier)
    {
    }

    public function getUserIdentifier(): string
    {
        return $this->userIdentifier;
    }
}
