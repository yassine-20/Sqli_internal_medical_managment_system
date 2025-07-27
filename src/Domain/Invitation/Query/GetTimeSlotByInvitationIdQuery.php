<?php

namespace App\Domain\Invitation\Query;

class GetTimeSlotByInvitationIdQuery
{
    public function __construct(
        private array $invitations,
        private string $reminderType,
    ) {
    }

    public function getInvitations(): array
    {
        return $this->invitations;
    }

    public function getReminderType(): string
    {
        return $this->reminderType;
    }
}
