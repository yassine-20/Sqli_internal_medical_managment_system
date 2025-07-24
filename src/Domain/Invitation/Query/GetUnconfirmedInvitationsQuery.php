<?php

namespace App\Domain\Invitation\Query;

class GetUnconfirmedInvitationsQuery
{
    public function __construct(private readonly string $reminderType, private readonly \DateTimeImmutable $intervale)
    {
    }

    public function getReminderType(): string
    {
        return $this->reminderType;
    }

    public function getIntervale(): \DateTimeImmutable
    {
        return $this->intervale;
    }
}