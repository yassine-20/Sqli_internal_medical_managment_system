<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Query\Reminder;

/**
 * This interface is shared between all **PENDING** invitation queries.
 */
interface PendingInvitationQueryInterface
{
    public function getLimitDate(): \DateTimeInterface;
}
