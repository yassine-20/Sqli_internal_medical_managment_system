<?php

namespace App\Domain\Invitation\Query\Reminder;

final readonly class CollaboratorPendingInvitationsQuery implements PendingInvitationQueryInterface
{
    public function __construct(private \DateTimeInterface $limitDate)
    {
    }

    public function getLimitDate(): \DateTimeInterface
    {
        return $this->limitDate;
    }
}
